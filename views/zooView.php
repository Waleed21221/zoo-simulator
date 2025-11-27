<!DOCTYPE html>
<html>
<head>
<title>Zoo Simulator</title>
</head>

<body>
<link rel="stylesheet" href="views/style.css">
<h1> Zoo Simulator</h1>
<h2>Time Passed: <?= $zoo->time ?> hours</h2>

<div class="buttons">
    <a href="?action=hour"><button>Pass 1 Hour</button></a>
    <a href="?action=feed"><button>Feed Animals</button></a>
    <a href="?reset=1"><button style="background:#dc3545">Reset Zoo</button></a>
</div>

<div class="container">
<?php foreach ($zoo->animals as $i => $a): ?>
    <div class="card">
        <img src="<?= $a->image ?>" alt="<?= $a->type ?>">

        <h3><?= $a->type ?> #<?= $i+1 ?></h3>

        <p>Health: <b><?= number_format($a->health, 2) ?>%</b></p>

        <?php if ($a->alive): ?>
            <p class="status-alive">Status: Alive</p>
        <?php else: ?>
            <p class="status-dead">Status: Dead</p>
        <?php endif; ?>

        <?php if ($a instanceof Elephant && $a->cannotWalk && $a->alive): ?>
            <p style="color:orange; font-weight:bold;">Cannot Walk</p>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
