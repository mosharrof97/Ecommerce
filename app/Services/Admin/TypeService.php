<?php

namespace App\Services\Admin;


use App\Repositories\Admin\Type\TypeRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TypeService
{
    protected $typeRepository;

    public function __construct(TypeRepositoryInterface $typeRepository)
    {
        $this->typeRepository = $typeRepository;
    }

    public function getAlltypes()
    {
        return $this->typeRepository->getAll();
    }

    public function store($data)
    {
        if (isset($data['translations'])) {
            foreach ($data['translations'] as $locale => $translation) {
                if (empty($data['slug'])) {
                    $data['slug'] = Str::slug($translation['name']);
                }
            }
        }

        if (isset($data['logo_url']) && $data['logo_url'] instanceof \Illuminate\Http\UploadedFile) {
            $logoPath = $data['logo_url']->store('types/logos', 'public');
        } else {
            $logoPath = null;
        }

        $status = $data['status'] ?? 'active';

        $typeData = [
            'slug' => $data['slug'],
            'logo_url' => $logoPath,
            'status' => $status,
        ];

        $type = $this->typeRepository->store($typeData);

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $locale => $translation) {
                $type->translations()->create([
                    'language_code' => $locale,
                    'name' => $translation['name'],
                    'description' => $translation['description'] ?? null,
                ]);
            }
        }

        return $type;
    }

    public function updatetype($id, $data)
    {
        $type = $this->typeRepository->find($id);

        if (isset($data['logo_url']) && $data['logo_url'] instanceof \Illuminate\Http\UploadedFile) {
            if ($type->logo_url && Storage::exists('public/'.$type->logo_url)) {
                Storage::delete('public/'.$type->logo_url);
            }

            $logoPath = $data['logo_url']->store('types/logos', 'public');
            $type->logo_url = $logoPath;
        }

        if (empty($data['slug'])) {
            $type->slug = Str::slug($data['translations']['en']['name'] ?? 'default'); // Default to 'default' if no name provided
        }

        $type->status = $data['status'] ?? 'active';

        $type->save();

        if (isset($data['translations'])) {
            foreach ($data['translations'] as $locale => $translation) {
                $typeTranslation = $type->translations()->where('locale', $locale)->first();

                if ($typeTranslation) {
                    $typeTranslation->update([
                        'name' => $translation['name'],
                        'description' => $translation['description'] ?? null,
                    ]);
                } else {
                    $type->translations()->create([
                        'language_code' => $locale,
                        'name' => $translation['name'],
                        'description' => $translation['description'] ?? null,
                    ]);
                }
            }
        }

        return $type;
    }

    public function deletetype($id)
    {
        $type = $this->typeRepository->find($id);

        if ($type->logo_url && Storage::exists('public/'.$type->logo_url)) {
            Storage::delete('public/'.$type->logo_url);
        }

        $type->translations()->delete();

        return $type->delete();
    }

    public function gettypeById($id)
    {
        return $this->typeRepository->find($id);
    }

    public function createtype(array $data)
    {
        return $this->typeRepository->create($data);
    }
}
