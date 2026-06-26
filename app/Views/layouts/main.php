<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
<?= $title ?? 'Tech Company'; ?>
</title>

<link rel="stylesheet"
      href="<?= base_url('assets/app.css'); ?>">

</head>

<body class="bg-white text-gray-800">

<?= view('partials/navbar'); ?>

<?= $this->renderSection('content'); ?>

<?= view('partials/footer'); ?>

</body>
</html>