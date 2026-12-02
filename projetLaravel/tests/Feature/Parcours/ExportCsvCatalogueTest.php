<?php

namespace Tests\Feature\Parcours;

use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('parcours')]
class ExportCsvCatalogueTest extends TestCase
{
    use RefreshDatabase;

    private const EXPORT_URL = '/livres/export';

    public function test_le_catalogue_propose_le_telechargement_du_csv(): void
    {
        $this->get('/livres')
            ->assertOk()
            ->assertSee(self::EXPORT_URL, false);

        $this->get(self::EXPORT_URL)
            ->assertOk()
            ->assertDownload('catalogue.csv');
    }

    public function test_le_csv_contient_les_entetes_et_une_ligne_par_livre(): void
    {
        Livre::factory()->count(2)->create();

        $contenu = $this->get(self::EXPORT_URL)
            ->assertOk()
            ->streamedContent();

        $lignes = $this->lireCsv($contenu);

        $this->assertSame(
            ['titre', 'auteur', 'annee', 'categorie', 'disponibilite'],
            $lignes[0],
        );
        $this->assertCount(3, $lignes);
    }

    public function test_le_csv_utilise_le_nom_de_categorie_et_le_statut_de_disponibilite(): void
    {
        $categorie = Categorie::factory()->create(['nom' => 'Roman']);

        Livre::factory()->create([
            'titre' => 'Disponible',
            'categorie_id' => $categorie->id,
            'disponible' => true,
        ]);
        Livre::factory()->indisponible()->create([
            'titre' => 'Emprunte',
            'categorie_id' => $categorie->id,
        ]);

        $lignes = $this->lireCsv(
            $this->get(self::EXPORT_URL)->assertOk()->streamedContent(),
        );
        $livresParTitre = array_column(array_slice($lignes, 1), null, 0);

        $this->assertSame(
            ['Disponible', 'Roman', 'Disponible'],
            [
                $livresParTitre['Disponible'][0],
                $livresParTitre['Disponible'][3],
                $livresParTitre['Disponible'][4],
            ],
        );
        $this->assertSame(
            ['Emprunte', 'Roman', 'Emprunté'],
            [
                $livresParTitre['Emprunte'][0],
                $livresParTitre['Emprunte'][3],
                $livresParTitre['Emprunte'][4],
            ],
        );
    }

    public function test_le_csv_preserve_l_utf8_les_virgules_et_les_guillemets(): void
    {
        $categorie = Categorie::factory()->create(['nom' => 'Roman']);
        Livre::factory()->create([
            'titre' => 'Livre, "spécial"',
            'auteur' => 'Émile Zola',
            'categorie_id' => $categorie->id,
        ]);

        $contenu = $this->get(self::EXPORT_URL)
            ->assertOk()
            ->streamedContent();
        $lignes = $this->lireCsv($contenu);

        $this->assertTrue(mb_check_encoding($contenu, 'UTF-8'));
        $this->assertSame('Livre, "spécial"', $lignes[1][0]);
        $this->assertSame('Émile Zola', $lignes[1][1]);
    }

    /**
     * @return list<list<string|null>>
     */
    private function lireCsv(string $contenu): array
    {
        $flux = fopen('php://temp', 'r+');
        $this->assertNotFalse($flux);
        fwrite($flux, $contenu);
        rewind($flux);

        $lignes = [];

        while (($ligne = fgetcsv($flux, null, ',', '"', '')) !== false) {
            $lignes[] = $ligne;
        }

        fclose($flux);

        return $lignes;
    }
}
