-- Reference schema for the legacy tb_downloads table this project reads
-- and writes. On Locaweb production the table already exists; this file
-- is only needed to set up a local MySQL instance for development.
--
-- Mirrors the real table (SHOW CREATE TABLE on the production database):
--   * latin1 / MyISAM, as originally created. The app connects with
--     utf8mb4 and MySQL converts on the fly.
--   * No unique key on arq_down: several rows share the same file, so the
--     app only deletes a file from disk once no row references it.
--   * linkerts_down is not used by this app (left NULL on insert).

CREATE TABLE IF NOT EXISTS tb_downloads (
    cd_down INT(8) UNSIGNED NOT NULL AUTO_INCREMENT,
    nm_down VARCHAR(100) COLLATE latin1_general_ci NOT NULL DEFAULT '',
    arq_down VARCHAR(150) COLLATE latin1_general_ci NOT NULL DEFAULT '',
    data_down DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
    linkerts_down DATETIME DEFAULT NULL,
    PRIMARY KEY (cd_down)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
