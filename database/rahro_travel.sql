CREATE DATABASE IF NOT EXISTS rahro_travel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rahro_travel;

DROP TABLE IF EXISTS articles;
CREATE TABLE articles (
    id INT NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    short_text TEXT NOT NULL,
    category VARCHAR(100) NOT NULL,
    content_file VARCHAR(255) NOT NULL,
    photo VARCHAR(255) DEFAULT '',
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO articles (title, short_text, category, content_file, photo) VALUES
('استانبول؛ شهری میان دو قاره', 'از کوچه‌های تاریخی تا اسکله‌های بسفر؛ راهنمایی برای کشف آرام و لذت‌بخش استانبول.', 'شهرگردی', 'content/istanbul.html', ''),
('ماسوله؛ قدم زدن روی بام خانه‌ها', 'روایتی از روستایی پلکانی در دل مه، با کوچه‌هایی که هر کدام قصه‌ای دارند.', 'طبیعت‌گردی', 'content/masuleh.html', ''),
('یک شب در سکوت کویر', 'برای تجربه آسمان پرستاره و افق بی‌انتها، سفر کویری را با آمادگی و برنامه‌ریزی آغاز کنید.', 'ماجراجویی', 'content/desert.html', '');
