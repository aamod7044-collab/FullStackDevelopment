<main>
    <section>
        <h2><?= e($heading) ?></h2>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="course-form">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= e($title) ?>">

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= e($description) ?></textarea>

            <label for="level">Level</label>
            <select id="level" name="level">
                <?php foreach (LEVELS as $option): ?>
                    <option <?= $level === $option ? 'selected' : '' ?>><?= $option ?></option>
                <?php endforeach; ?>
            </select>

            <label for="weeks">Length (weeks)</label>
            <input type="number" id="weeks" name="weeks" value="<?= e($weeks) ?>">

            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

            <button type="submit"><?= e($button) ?></button>
            <a href="index.php">Cancel</a>
        </form>
    </section>
</main>
