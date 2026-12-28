@props(['subject', 'reviews', 'files', 'myReview', 'myFiles'])

@php
    $parameters = ['kind' => App\Support\Voices::kind($subject), 'slug' => $subject->slug];
    $firstName = fn ($user) => Str::before(trim($user->name), ' ');
@endphp

<section class="voices wrap" id="voices">
    <header>
        <h2>{{ __('site.voices.title') }}</h2>
        <x-rating :value="$subject->rating" :count="$subject->reviews_count" />
    </header>

    @if (session('voices'))
        <p class="voices-note" role="status">{{ session('voices') }}</p>
    @endif

    @if ($files->isNotEmpty())
        <div class="snaps" data-album aria-label="{{ __('site.voices.files') }}">
            @foreach ($files as $file)
                <figure>
                    @if ($file->kind === 'video')
                        <video controls preload="metadata" playsinline src="{{ $file->src() }}" aria-label="{{ $file->caption ?: $subject->name }}"></video>
                    @else
                        <a href="{{ $file->src() }}" data-photo data-caption="{{ collect([$file->caption, $firstName($file->user)])->filter()->join(' · ') }}" aria-label="{{ __('site.place.open_photo') }}">
                            <img src="{{ $file->thumb() }}" alt="{{ $file->caption ?: $subject->name }}" width="{{ $file->width }}" height="{{ $file->height }}" loading="lazy" decoding="async">
                        </a>
                    @endif
                    <figcaption><bdi>{{ $firstName($file->user) }}</bdi> <x-report :subject="$file" /></figcaption>
                </figure>
            @endforeach
        </div>
        <x-viewer />
    @endif

    <div class="voices-body">
        <div class="voices-list">
            @forelse ($reviews as $review)
                <article class="review">
                    <header>
                        <strong><bdi>{{ $firstName($review->user) }}</bdi></strong>
                        <x-rating :value="$review->rating" />
                        <time datetime="{{ $review->created_at->toDateString() }}">{{ __('site.months')[$review->created_at->month - 1] }} {{ $review->created_at->year }}</time>
                    </header>
                    @if ($review->body)
                        <div dir="auto"><x-prose :text="$review->body" /></div>
                    @endif
                    @if ($review->reply)
                        <div class="review-reply">
                            <strong>{{ __('site.voices.reply', ['site' => site_text('site.name')]) }}</strong>
                            <div dir="auto"><x-prose :text="$review->reply" /></div>
                        </div>
                    @endif
                    <x-report :subject="$review" />
                </article>
            @empty
                <p class="quiet">{{ __('site.voices.none') }}</p>
            @endforelse

            @if ($reviews->hasPages())
                <nav class="pages">
                    @if ($reviews->previousPageUrl()) <a class="link" rel="prev" href="{{ $reviews->previousPageUrl() }}">{{ __('site.place.prev') }}</a> @endif
                    @if ($reviews->nextPageUrl()) <a class="link" rel="next" href="{{ $reviews->nextPageUrl() }}">{{ __('site.place.next') }}</a> @endif
                </nav>
            @endif
        </div>

        @auth
            <div class="voices-forms letter-paper">
                <h3>{{ __('site.voices.write') }}</h3>
                @if ($myReview)
                    <x-moderation :item="$myReview" />
                @endif
                <form method="post" action="{{ route('reviews.store', $parameters) }}">
                    @csrf
                    <fieldset class="score">
                        <legend>{{ __('site.voices.rating') }}</legend>
                        @foreach (range(1, 5) as $score)
                            <label title="{{ __('site.voices.scores')[$score - 1] }}">
                                <input type="radio" name="rating" value="{{ $score }}" required @checked((int) old('rating', $myReview?->rating) === $score)>
                                <span class="sr">{{ $score }}: {{ __('site.voices.scores')[$score - 1] }}</span>
                            </label>
                        @endforeach
                    </fieldset>
                    @error('rating') <p class="field-error">{{ $message }}</p> @enderror
                    <label for="review-body">{{ __('site.voices.body') }}</label>
                    <textarea id="review-body" name="body" rows="4" maxlength="2000" dir="auto">{{ old('body', $myReview?->body) }}</textarea>
                    @error('body') <p class="field-error">{{ $message }}</p> @enderror
                    <button class="button" type="submit">{{ __($myReview ? 'site.voices.update' : 'site.voices.send') }}</button>
                </form>
                @if ($myReview)
                    <x-remove :action="route('reviews.destroy', $myReview)" />
                @endif

                <h3>{{ __('site.voices.add_files') }}</h3>
                @foreach ($myFiles as $file)
                    <div class="my-file">
                        @if ($file->kind === 'video')
                            <video preload="metadata" src="{{ $file->src() }}"></video>
                        @else
                            <img src="{{ $file->thumb() }}" alt="">
                        @endif
                        <x-moderation :item="$file" />
                        <x-remove :action="route('contributions.destroy', $file)" />
                    </div>
                @endforeach
                <form method="post" action="{{ route('contributions.store', $parameters) }}" enctype="multipart/form-data"
                    data-upload data-photo-mb="{{ App\Http\Requests\UploadRules::PHOTO_MB }}" data-video-mb="{{ App\Http\Requests\UploadRules::VIDEO_MB }}"
                    data-seconds="{{ App\Http\Requests\UploadRules::VIDEO_SECONDS }}" data-refused="{{ __('site.voices.errors.files') }}" data-busy="{{ __('site.voices.uploading') }}">
                    @csrf
                    <label for="files">{{ __('site.voices.choose') }}</label>
                    <input id="files" type="file" name="files[]" multiple required accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime">
                    <p class="quiet">{{ __('site.voices.limits') }}</p>
                    <p class="field-error" data-problem role="alert">{{ $errors->first('files') ?: $errors->first('files.*') }}</p>
                    <label for="caption">{{ __('site.voices.caption') }}</label>
                    <input id="caption" type="text" name="caption" maxlength="190" dir="auto" value="{{ old('caption') }}">
                    <label class="tick"><input type="checkbox" name="agree" value="1" required><span>{{ __('site.voices.agree') }}</span></label>
                    @error('agree') <p class="field-error">{{ $message }}</p> @enderror
                    <button class="button" type="submit">{{ __('site.voices.upload') }}</button>
                </form>
            </div>
        @elseif (Route::has('login'))
            <p class="voices-forms"><a class="button" href="{{ route('login') }}">{{ __('site.voices.login') }}</a></p>
        @endauth
    </div>

    <x-report :subject="$subject" />
</section>
