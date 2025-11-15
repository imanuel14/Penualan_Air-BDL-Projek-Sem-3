<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
 <?php $__env->slot('header', null, []); ?> 
<h2 class="font-semibold text-xl">Laporan Penjualan</h2>
 <?php $__env->endSlot(); ?>

<div class="py-4">
<form method="GET" action="<?php echo e(route('reports.index')); ?>" class="flex items-center space-x-3 mb-4">
    <div>
        <label>Dari Tanggal:</label>
        <input type="date" name="start_date" value="<?php echo e($start); ?>" class="border rounded p-2">
    </div>
    <div>
        <label>Sampai:</label>
        <input type="date" name="end_date" value="<?php echo e($end); ?>" class="border rounded p-2">
    </div>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Tampilkan</button>
    <a href="<?php echo e(route('reports.index')); ?>" class="px-4 py-2 bg-gray-400 text-white rounded">Reset</a>
</form>

<?php if($sales->count() > 0): ?>
<table class="w-full border mt-4">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2 border">Tanggal</th>
            <th class="p-2 border">Pelanggan</th>
            <th class="p-2 border">Total Transaksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td class="p-2 border text-center"><?php echo e($sale->created_at->format('d-m-Y H:i')); ?></td>
            <td class="p-2 border"><?php echo e($sale->customer->name ?? '-'); ?></td>
            <td class="p-2 border text-right">Rp <?php echo e(number_format($sale->total,0,',','.')); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

<div class="mt-4 p-3 bg-green-100 rounded">
    <p class="text-lg font-semibold">Total Omzet:
        <span class="text-green-700">Rp <?php echo e(number_format($totalOmzet,0,',','.')); ?></span>
    </p>
</div>

<?php else: ?>
<div class="p-3 bg-yellow-100 text-yellow-700 rounded">
    Tidak ada data penjualan untuk rentang waktu ini.
</div>
<?php endif; ?>
</div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\penjualan_air\resources\views/reports/index.blade.php ENDPATH**/ ?>