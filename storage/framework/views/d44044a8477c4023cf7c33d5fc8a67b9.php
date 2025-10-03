<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="box box-primary box-solid">
    <div class="box-header">
        <h3 class="box-title">
            <i class="fas fa-map-marker-alt mr-1"></i><?php echo e($judul_widget); ?>

        </h3>
    </div>
    <div class="box-body">
        <div id="map_wilayah" style="height:200px;"></div>
        <a href="https://www.openstreetmap.org/#map=15/<?php echo e($data_config['lat']); ?>/<?php echo e($data_config['lng']); ?>" class="text-link">Buka peta</a>
    </div>
</div>

<script>
    //Jika posisi kantor desa belum ada, maka posisi peta akan menampilkan seluruh Indonesia
    <?php if(!empty($data_config['lat']) && !empty($data_config['lng'])): ?>
        var posisi = [<?php echo e($data_config['lat']); ?>, <?php echo e($data_config['lng']); ?>];
        var zoom = <?php echo e($data_config['zoom'] ?: 10); ?>;
    <?php else: ?>
        var posisi = [-1.0546279422758742, 116.71875000000001];
        var zoom = 10;
    <?php endif; ?>

    var options = {
        maxZoom: <?php echo e(setting('max_zoom_peta')); ?>,
        minZoom: <?php echo e(setting('min_zoom_peta')); ?>,
    };

    //Style polygon
    var style_polygon = {
        stroke: true,
        color: '#FF0000',
        opacity: 1,
        weight: 2,
        fillColor: '#8888dd',
        fillOpacity: 0.5
    };
    var wilayah_desa = L.map('map_wilayah', options).setView(posisi, zoom);

    //Menampilkan BaseLayers Peta
    var baseLayers = getBaseLayers(wilayah_desa, "<?php echo e(setting('mapbox_key')); ?>", "<?php echo e(setting('jenis_peta')); ?>");

    L.control.layers(baseLayers, null, {
        position: 'topright',
        collapsed: true
    }).addTo(wilayah_desa);

    <?php if(!empty($data_config['path'])): ?>
        var polygon_desa = <?php echo $data_config['path']; ?>;
        var kantor_desa = L.polygon(polygon_desa, style_polygon).bindTooltip("Wilayah Desa").addTo(wilayah_desa);
        wilayah_desa.fitBounds(kantor_desa.getBounds());
    <?php endif; ?>
</script>
<?php /**PATH C:\laragon\www\OpenSID-2509.0.0\/storage/app/themes/esensi/resources/views/widgets/peta_wilayah_desa.blade.php ENDPATH**/ ?>