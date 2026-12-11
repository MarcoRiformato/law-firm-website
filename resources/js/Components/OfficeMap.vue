<script setup>
/*
 * Office map based on OpenStreetMap: free, no API key.
 * (Replaces the old Google Maps Embed API iframe, whose key no longer works.)
 *
 * Marker coordinates for "Via alla Porta degli Archi 3, Genova" (house number 3,
 * geocoded with OpenStreetMap Nominatim).
 * To fix the marker position: open https://www.openstreetmap.org, right-click on
 * the building, "Show address", and copy latitude/longitude here.
 */
const LAT = 44.40598;
const LON = 8.93740;
const ADDRESS = 'Via alla Porta degli Archi 3, 16121 Genova';

const d = 0.0035;
const bbox = [LON - d * 1.4, LAT - d, LON + d * 1.4, LAT + d].map((n) => n.toFixed(5)).join(',');
const embedUrl = `https://www.openstreetmap.org/export/embed.html?bbox=${bbox}&layer=mapnik&marker=${LAT},${LON}`;
const osmUrl = `https://www.openstreetmap.org/?mlat=${LAT}&mlon=${LON}#map=18/${LAT}/${LON}`;
// Plain Google Maps link (URL scheme, no API key required)
const directionsUrl = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(ADDRESS)}`;
</script>

<template>
    <div>
        <div class="w-full overflow-hidden rounded-md border border-gray-200" style="height: 300px;">
            <iframe
                class="h-full w-full border-0"
                :src="embedUrl"
                title="Mappa: Studio Legale Avv. Giuseppe Inglese, Via alla Porta degli Archi 3, Genova"
                loading="lazy"
                referrerpolicy="no-referrer"
            />
        </div>
        <p class="mt-2 text-sm text-gray-600">
            <a :href="osmUrl" target="_blank" rel="noopener" class="underline hover:text-gray-900">Mappa ingrandita</a>
            <span class="mx-2">·</span>
            <a :href="directionsUrl" target="_blank" rel="noopener" class="underline hover:text-gray-900">Indicazioni stradali</a>
            <span class="mx-2">·</span>
            <span>© contributori <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener" class="underline">OpenStreetMap</a></span>
        </p>
    </div>
</template>
