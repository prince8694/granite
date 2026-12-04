<?php

namespace Tests\Feature;

use App\Models\Petition;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PetitionTest extends TestCase
{
    use RefreshDatabase;

    public function test_petition_form_and_list_are_available(): void
    {
        $this->get(route('petitions.create'))
            ->assertOk()
            ->assertSee('Petition details')
            ->assertSee('Supporting document')
            ->assertSee('Description')
            ->assertSee('Remarks')
            ->assertSee(route('petitions.index'));

        $this->get(route('petitions.index'))
            ->assertOk()
            ->assertSee('No petitions yet');
    }

    public function test_petition_and_optional_document_can_be_added_and_listed(): void
    {
        Storage::fake('local');

        $response = $this->post(route('petitions.store'), [
            'name' => 'Avery Example',
            'pen' => 'ABC1234',
            'email' => 'avery@example.com',
            'description' => 'A request to improve community access.',
            'remarks' => 'Please review the attached supporting information.',
            'document' => UploadedFile::fake()->create('supporting-document.pdf', 128, 'application/pdf'),
        ]);

        $response->assertRedirect(route('petitions.create'))
            ->assertSessionHas('status');

        $petition = Petition::query()->where('email', 'avery@example.com')->firstOrFail();
        $document = $petition->documents()->firstOrFail();

        $this->assertSame('Avery Example', $petition->name);
        $this->assertSame('ABC1234', $petition->pen);
        $this->assertSame('A request to improve community access.', $petition->description);
        $this->assertSame('Please review the attached supporting information.', $petition->remarks);
        $this->assertSame('supporting-document.pdf', $document->original_name);
        Storage::disk('local')->assertExists($document->file_path);

        $this->get(route('petitions.index'))
            ->assertOk()
            ->assertSee('Avery Example')
            ->assertSee('A request to improve community access.')
            ->assertSee('Please review the attached supporting information.')
            ->assertSee('supporting-document.pdf')
            ->assertSee(route('petitions.show', $petition));

        $this->get(route('petitions.show', $petition))
            ->assertOk()
            ->assertSee('Petition information')
            ->assertSee('Supporting documents')
            ->assertSee('A request to improve community access.')
            ->assertSee('Please review the attached supporting information.')
            ->assertSee(route('petitions.documents.preview', [$petition, $document]))
            ->assertSee('data-pdf-preview')
            ->assertSee('Loading PDF preview');

        $previewResponse = $this->get(route('petitions.documents.preview', [$petition, $document]));

        $previewResponse->assertOk();
        $previewResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('inline;', $previewResponse->headers->get('content-disposition'));

        $this->get(route('petitions.documents.download', [$petition, $document]))
            ->assertOk();
    }

    public function test_required_petition_details_are_validated(): void
    {
        $this->from(route('petitions.create'))
            ->post(route('petitions.store'), [])
            ->assertRedirect(route('petitions.create'))
            ->assertSessionHasErrors(['name', 'pen', 'email']);

        $this->assertDatabaseCount('petitions', 0);
    }
}
