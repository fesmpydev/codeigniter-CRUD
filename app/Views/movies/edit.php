<h2>Editar pelicula</h2>

<form action="/movies/update/<?= esc($movies['id']) ?>" method="post">
    <label for="name">
        <input type="text" name="name" placeholder="Nombre pelicula" value="<?= esc($movies['name']) ?>">
    </label>

    <label for="anio">
        <input type="number" name="anio" placeholder="Anio de la pelicula" value="<?= esc($movies['anio']) ?>">
    </label>

    <label for="category">
        <input type="text" name="category" placeholder="Categoria de la pelicula" value="<?= esc($movies['category']) ?>">
    </label>

    <button type="submit">Actualizar pelicula</button>
</form>