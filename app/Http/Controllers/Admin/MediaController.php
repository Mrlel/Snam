<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use App\Models\Media;
use App\Models\MediaImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class MediaController extends Controller
{

    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('admin.medias.create');
    }

    /**
 * Affiche la galerie publique
 */
public function galerie()
{
    $medias = Media::with('images')->latest()->paginate(12);
    return view('medias.galerie', compact('medias'));
}

/**
 * Affiche les détails d'un média (côté client)
 */
public function show(Media $media)
{
    $media->load('images');
    return view('admin.medias.show', compact('media'));
}

    /**
     * Enregistre le média et ses images
     */
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'type' => 'required|in:galerie,evenement,banniere',
            'date' => 'required|date',
            'images' => 'required|array|min:1|max:50',
            'images.*' => 'image|mimes:jpg,png,jpeg,webp|max:5120' // 5MB par image
        ], [
            'images.required' => 'Veuillez sélectionner au moins une image.',
            'images.min' => 'Au moins une image est requise.',
            'images.max' => 'Maximum 50 images par média.',
            'images.*.image' => 'Tous les fichiers doivent être des images.',
            'images.*.mimes' => 'Format accepté: JPG, PNG, JPEG, WebP.',
            'images.*.max' => 'Chaque image ne doit pas dépasser 5MB.',
        ]);

        try {
            DB::beginTransaction();

            // Créer le média
            $media = Media::create([
                'titre' => $validated['titre'],
                'type' => $validated['type'],
                'date' => $validated['date'],
            ]);

            // Traiter et sauvegarder les images
            $this->storeMediaImages($media, $request->file('images'));

            DB::commit();

            return redirect()
                ->route('medias.index')
                ->with('success', "Média créé avec succès ! ({$media->images()->count()} images)");

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Supprimer les images déjà uploadées en cas d'erreur
            if (isset($media)) {
                $this->deleteMediaImages($media);
                $media->delete();
            }

            return redirect()
                ->back()
                ->with('error', 'Une erreur est survenue lors de l\'enregistrement.')
                ->withInput();
        }
    }

    /**
     * Traite et stocke les images du média
     */
    private function storeMediaImages(Media $media, $files): void
    {
        $ordre = 1;

        foreach ($files as $file) {
            try {
                // Générer un nom unique avec timestamp
                $filename = $this->generateFilename($file);
                
                // Stocker l'image
                $path = $file->storeAs(
                    'media/' . $media->id,
                    $filename,
                    'public'
                );

                // Créer l'enregistrement en base de données
                MediaImage::create([
                    'media_id' => $media->id,
                    'fichier' => $path,
                    'ordre' => $ordre++,
                ]);

            } catch (\Exception $e) {
                \Log::error("Erreur lors du stockage de l'image: " . $e->getMessage());
                throw $e;
            }
        }
    }

    /**
     * Génère un nom unique pour l'image
     */
    private function generateFilename($file): string
    {
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        
        // Nettoyer le nom et ajouter un timestamp
        $cleanName = preg_replace('/[^a-z0-9-_]/i', '-', $name);
        $timestamp = time();
        
        return "{$cleanName}-{$timestamp}.{$extension}";
    }

    /**
     * Supprime les images d'un média
     */
    private function deleteMediaImages(Media $media): void
    {
        foreach ($media->images as $image) {
            Storage::disk('public')->delete($image->fichier);
        }
        $media->images()->delete();
    }

    /**
     * Liste tous les médias
     */
    public function index()
    {
        $medias = Media::with('images')
            ->latest()
            ->paginate(10);

        return view('admin.medias.index', compact('medias'));
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(Media $media)
    {
        $media->load('images');
        $medias = Media::with('images')->latest()->get();
        return view('admin.medias.edit', compact('media', 'medias'));
    }

    /**
     * Met à jour un média
     */
    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'type' => 'required|in:galerie,evenement,banniere',
            'date' => 'required|date',
            'images' => 'array|max:50',
            'images.*' => 'image|mimes:jpg,png,jpeg,webp|max:5120',
            'images_to_delete' => 'array',
            'images_to_delete.*' => 'exists:media_images,id'
        ]);

        try {
            DB::beginTransaction();

            // Mettre à jour les infos du média
            $media->update([
                'titre' => $validated['titre'],
                'type' => $validated['type'],
                'date' => $validated['date'],
            ]);

            // Supprimer les images sélectionnées
            if (!empty($validated['images_to_delete'])) {
                $this->deleteSelectedImages($validated['images_to_delete']);
            }

            // Ajouter les nouvelles images
            if ($request->hasFile('images')) {
                $nextOrder = $media->images()->max('ordre') + 1 ?? 1;
                $this->storeMediaImagesWithOrder($media, $request->file('images'), $nextOrder);
            }

            DB::commit();

            return redirect()
                ->route('medias.index', $media)
                ->with('success', 'Média mis à jour avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Une erreur est survenue lors de la mise à jour.')
                ->withInput();
        }
    }

    /**
     * Stocke les images avec un ordre spécifique
     */
    private function storeMediaImagesWithOrder(Media $media, $files, $startOrder = 1): void
    {
        $ordre = $startOrder;

        foreach ($files as $file) {
            try {
                $filename = $this->generateFilename($file);
                $path = $file->storeAs(
                    'media/' . $media->id,
                    $filename,
                    'public'
                );

                MediaImage::create([
                    'media_id' => $media->id,
                    'fichier' => $path,
                    'ordre' => $ordre++,
                ]);

            } catch (\Exception $e) {
                \Log::error("Erreur stockage image: " . $e->getMessage());
                throw $e;
            }
        }
    }

    /**
     * Supprime une image spécifique
     */
    private function deleteSelectedImages(array $imageIds): void
    {
        $images = MediaImage::whereIn('id', $imageIds)->get();

        foreach ($images as $image) {
            Storage::disk('public')->delete($image->fichier);
            $image->delete();
        }
    }

    /**
     * Supprime complètement un média
     */
    public function destroy(Media $media)
    {
        try {
            DB::beginTransaction();

            $this->deleteMediaImages($media);
            $media->delete();

            DB::commit();

            return redirect()
                ->route('medias.index')
                ->with('success', 'Média supprimé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Impossible de supprimer le média.');
        }
    }

    /**
     * Réordonne les images d'un média (via AJAX)
     */
    public function reorderImages(Request $request)
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*' => 'required|integer|exists:media_images,id'
        ]);

        try {
            foreach ($validated['order'] as $position => $imageId) {
                MediaImage::where('id', $imageId)->update(['ordre' => $position + 1]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Ordre des images mis à jour.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour.'
            ], 500);
        }
    }

    /**
     * Supprime une image via AJAX
     */
    public function deleteImage(MediaImage $image)
    {
        try {
            Storage::disk('public')->delete($image->fichier);
            $image->delete();

            return response()->json([
                'success' => true,
                'message' => 'Image supprimée avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression.'
            ], 500);
        }
    }
}