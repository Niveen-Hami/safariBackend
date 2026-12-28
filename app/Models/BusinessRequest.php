<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Enums\RequestStatus;
use App\Models\Concerns\HasMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** An owner asking for their business to be listed. */
class BusinessRequest extends Model
{
    use HasFactory, HasMedia;

    protected $guarded = ['id'];

    protected $attributes = ['status' => 'new'];

    protected function casts(): array
    {
        return ['latitude' => 'float', 'longitude' => 'float', 'status' => RequestStatus::class];
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(BusinessType::class, 'business_type_id');
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function isOpen(): bool
    {
        return in_array($this->status, [RequestStatus::New, RequestStatus::Contacted], true);
    }

    /** Turns the request into a draft, so the texts can be checked before anyone sees it. */
    public function accept(): Business
    {
        return DB::transaction(function () {
            $business = Business::create([
                ...$this->only(['business_type_id', 'governorate_id', 'latitude', 'longitude', 'map_url', 'phone', 'website']),
                'slug' => $this->freeSlug(),
                'name' => array_fill_keys(array_unique(['en', $this->locale]), $this->business_name),
                'description' => [$this->locale => $this->description],
                'address' => $this->address ? [$this->locale => $this->address] : null,
                'status' => PublishStatus::Draft,
                'verified_at' => today(),
            ]);

            if ($this->destination_id) {
                $business->destinations()->attach($this->destination_id);
            }

            $this->media()->update(['mediable_type' => $business->getMorphClass(), 'mediable_id' => $business->id]);
            $this->update(['status' => RequestStatus::Accepted, 'business_id' => $business->id]);

            return $business;
        });
    }

    private function freeSlug(): string
    {
        $slug = Str::slug($this->business_name) ?: 'business';

        return in_array($slug, ['new'], true) || Business::where('slug', $slug)->exists() ? $slug.'-'.$this->id : $slug;
    }
}
