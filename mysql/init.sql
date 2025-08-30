-- 初回起動時、自動で実行されます
USE sampledb;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  hiragana VARCHAR(100) NOT NULL
);

INSERT INTO users (name, hiragana) VALUES
('Tensei', 'てんせい'),
('Matsugami', 'まつがみ'),
('MatsugamiTensei', 'まつがみてんせい');
