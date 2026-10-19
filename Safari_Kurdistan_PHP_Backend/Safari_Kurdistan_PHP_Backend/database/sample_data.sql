USE safari_kurdistan;

INSERT IGNORE INTO governorates (name, slug, description, image_url) VALUES
('أربيل', 'erbil', 'مدينة أربيل ومعالمها السياحية.', 'images/erbil.jpg.jpg'),
('السليمانية', 'sulaymaniyah', 'وجهات طبيعية وثقافية في السليمانية.', 'images/sulaymaniyah.jpg.jpg'),
('دهوك', 'duhok', 'طبيعة جبلية ووجهات سياحية في دهوك.', 'images/duhok.jpg.jpg');

INSERT IGNORE INTO destinations
(governorate_id, name, slug, description, image_url, category, location, is_published)
SELECT id, 'قلعة أربيل', 'erbil-citadel', 'أحد أبرز المعالم التاريخية في أربيل.', 'images/erbil.jpg.jpg', 'تاريخ وثقافة', 'أربيل', 1
FROM governorates WHERE slug = 'erbil';

INSERT IGNORE INTO destinations
(governorate_id, name, slug, description, image_url, category, location, is_published)
SELECT id, 'وجهة طبيعية في السليمانية', 'sulaymaniyah-nature', 'مثال أولي قابل للتعديل من لوحة قاعدة البيانات.', 'images/sulaymaniyah.jpg.jpg', 'طبيعة', 'السليمانية', 1
FROM governorates WHERE slug = 'sulaymaniyah';

INSERT IGNORE INTO destinations
(governorate_id, name, slug, description, image_url, category, location, is_published)
SELECT id, 'وجهة جبلية في دهوك', 'duhok-mountains', 'مثال أولي قابل للتعديل من لوحة قاعدة البيانات.', 'images/duhok.jpg.jpg', 'جبال', 'دهوك', 1
FROM governorates WHERE slug = 'duhok';

INSERT IGNORE INTO experiences
(destination_id, title, slug, description, image_url, category, is_published)
SELECT id, 'استكشاف المعالم التاريخية', 'historical-sites', 'تجربة للتعرف على تاريخ المنطقة.', image_url, 'ثقافة', 1
FROM destinations WHERE slug = 'erbil-citadel';
