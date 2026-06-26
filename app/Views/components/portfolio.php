<section class="bg-gray-100 py-24">

<div class="container mx-auto">

<h2 class="text-4xl font-bold text-center mb-16">

Latest Projects

</h2>

<div class="grid lg:grid-cols-3 gap-8">

<?php foreach($projects as $project): ?>

<div class="bg-white rounded-xl overflow-hidden">

<img
src="<?= $project['image']; ?>"
class="w-full h-64 object-cover">

<div class="p-6">

<h3 class="font-bold text-xl">

<?= $project['title']; ?>

</h3>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

</section>