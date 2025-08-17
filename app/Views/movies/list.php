<a href="/movies/create">Crear una nueva pelicula</a>

<h2>Lista de peliculas</h2>


<ul>
    <?php if (empty($movies)): ?>

        <p>Por el momento no hay peliculas</p>

    <?php else: ?>

        <?php foreach ($movies as $m): ?>
            <li>
                <?= esc($m['name']) ?> - categoria: <?= esc($m['category']) ?> - (<?= esc($m['anio']) ?>)

                <a href="/movies/edit/<?= esc($m['id']) ?>">Editar</a>
                <a href="/movies/delete/<?= esc($m['id']) ?>">Eliminar</a>
            </li>
        <?php endforeach; ?>

    <?php endif; ?>
</ul>