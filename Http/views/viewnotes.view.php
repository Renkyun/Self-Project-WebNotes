<?php
require BASE_PATH . 'Http/partials/toppage.php';
require BASE_PATH . 'Http/partials/header.php';
require BASE_PATH . 'Http/partials/nav.php';

?>

<div class="min-h-full">



  <main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">


      <div>
        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
          <dd class="mt-1 text-sm/6 text-gray-400 sm:col-span-2 sm:mt-0">
            <?php foreach ($notes as $note): ?>
              <a href="/note?id=<?= $note['id'] ?>">
                <p class="mt-1 text-sm/6 text-gray-400 hover:text-blue-600 line-clamp-2">
                  <?= htmlspecialchars($note['body']) ?></p>
              </a>
            <?php endforeach; ?>
          </dd>
        </div>
      </div>







    </div>
  </main>
</div>

</body>

</html>