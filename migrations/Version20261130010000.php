<?php
declare(strict_types=1);
namespace DoctrineMigrations;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
final class Version20261130010000 extends AbstractMigration
{
    public function getDescription(): string {return 'Identifiants réutilisables et activation des tourets par magasin';}
    public function up(Schema $schema): void
    {
        $this->addSql('DROP INDEX stores_code_unique');
        $this->addSql('CREATE UNIQUE INDEX stores_code_unique ON stores(lower(btrim(code))) WHERE deleted_at IS NULL');
        $this->addSql('DROP INDEX articles_sku_unique');
        $this->addSql('CREATE UNIQUE INDEX articles_sku_unique ON articles(lower(btrim(sku))) WHERE deleted_at IS NULL');
        $this->addSql('ALTER TABLE stores ADD reels_enabled boolean NOT NULL DEFAULT false');
        $this->addSql('UPDATE stores SET reels_enabled=ca_enabled OR EXISTS(SELECT 1 FROM cable_reels r WHERE r.store_id=stores.id)');
        $this->addSql(<<<'SQL'
DO $migration$ DECLARE definition text; BEGIN
 definition:=pg_get_functiondef('sync_article_scan_codes()'::regprocedure);
 IF strpos(definition,'FROM jsonb_array_elements_text(NEW.scan_codes) value;')=0 THEN RAISE EXCEPTION 'Unexpected scan code function'; END IF;
 EXECUTE replace(definition,'FROM jsonb_array_elements_text(NEW.scan_codes) value;','FROM jsonb_array_elements_text(NEW.scan_codes) value WHERE NEW.deleted_at IS NULL;');
END $migration$
SQL);
        $this->addSql('DROP TRIGGER articles_scan_codes ON articles');
        $this->addSql('CREATE TRIGGER articles_scan_codes AFTER INSERT OR UPDATE OF scan_codes,deleted_at ON articles FOR EACH ROW EXECUTE FUNCTION sync_article_scan_codes()');
        $this->addSql('DELETE FROM article_scan_codes c USING articles a WHERE c.article_id=a.id AND a.deleted_at IS NOT NULL');
    }
    public function down(Schema $schema): void
    {
        $this->addSql("DO $$ BEGIN IF EXISTS(SELECT 1 FROM stores GROUP BY lower(btrim(code)) HAVING count(*)>1) OR EXISTS(SELECT 1 FROM articles GROUP BY lower(btrim(sku)) HAVING count(*)>1) OR EXISTS(SELECT 1 FROM articles CROSS JOIN LATERAL jsonb_array_elements_text(scan_codes) c GROUP BY c.value HAVING count(*)>1) OR EXISTS(SELECT 1 FROM stores WHERE reels_enabled<>ca_enabled) THEN RAISE EXCEPTION 'Retour arrière refusé : identifiants réutilisés ou réglages de tourets indépendants'; END IF; END $$");
        $this->addSql("DO $$ BEGIN EXECUTE replace(pg_get_functiondef('sync_article_scan_codes()'::regprocedure),'FROM jsonb_array_elements_text(NEW.scan_codes) value WHERE NEW.deleted_at IS NULL;','FROM jsonb_array_elements_text(NEW.scan_codes) value;'); END $$");
        $this->addSql('DROP TRIGGER articles_scan_codes ON articles');
        $this->addSql('CREATE TRIGGER articles_scan_codes AFTER INSERT OR UPDATE OF scan_codes ON articles FOR EACH ROW EXECUTE FUNCTION sync_article_scan_codes()');
        $this->addSql('UPDATE articles SET scan_codes=scan_codes WHERE deleted_at IS NOT NULL');
        $this->addSql('DROP INDEX stores_code_unique');$this->addSql('CREATE UNIQUE INDEX stores_code_unique ON stores(lower(btrim(code)))');
        $this->addSql('DROP INDEX articles_sku_unique');$this->addSql('CREATE UNIQUE INDEX articles_sku_unique ON articles(lower(btrim(sku)))');
        $this->addSql('ALTER TABLE stores DROP reels_enabled');
    }
}
