-- Atualiza um banco antigo, sem criar um novo.
-- Só para quem JÁ tem o banco antigo. Faça um backup antes.
USE plannerGo;
ALTER TABLE usuario MODIFY senha VARCHAR(255) NOT NULL;
ALTER TABLE events ADD id_usuario INT NULL, ADD INDEX (id_usuario);
-- Se der erro "Duplicate column name 'note'", ignore: a coluna já existe.
ALTER TABLE events ADD note VARCHAR(220) NULL;
-- Eventos antigos não têm dono. Veja os ids em "usuario", troque o 1 e rode:
-- UPDATE events SET id_usuario = 1 WHERE id_usuario IS NULL;
