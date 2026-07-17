<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lieuxmodel extends Model
{
    use hasFactory;
    protected $table = 'lieux';

    protected $fillable = ['nom', 'latitude', 'longitude', 'type_id'];

    public function type()
    {
        return $this->belongsTo(Type::class, 'type_id');
    }

    /**
     * Convertit ce lieu en Feature GeoJSON (RFC 7946).
     * Attention : GeoJSON utilise l'ordre [longitude, latitude], contrairement
     * à Leaflet qui utilise [latitude, longitude].
     */
    public function toGeoJsonFeature(): array
    {
        return [
            'type' => 'Feature',
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [(float) $this->longitude, (float) $this->latitude],
            ],
            'properties' => [
                'id' => $this->id,
                'nom' => $this->nom,
                'type' => $this->type ? $this->type->libelle : null,
            ],
        ];
    }
}
