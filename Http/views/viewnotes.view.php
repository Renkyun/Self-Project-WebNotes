<?php
require BASE_PATH . 'Http/partials/toppage.php';
require BASE_PATH . 'Http/partials/header.php';
require BASE_PATH . 'Http/partials/nav.php';

?>

<div class="min-h-full">



  <main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

      <form action="/delete" method="POST">
        <div>
          <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
            <dd class="mt-1 text-sm/6 text-gray-400 sm:col-span-2 sm:mt-0">
              <?php foreach ($notes as $note): ?>
                <div class="flex items-center gap-2">
                  <input
                    type="checkbox"
                    class="delete-checkbox hidden h-5 w-5 rounded-full text-red-600 focus:ring-red-500"
                    name="deleteId[]"
                    value="<?= $note['id'] ?>"> <a href="/note?id=<?= $note['id'] ?>">
                    <p class="mt-1 text-sm/6 text-gray-400 hover:text-blue-600 line-clamp-2">
                      <?= htmlspecialchars($note['body']) ?></p>
                  </a>
                </div>
              <?php endforeach; ?>
            </dd>
          </div>
        </div>
        <button type="button" id="delete-button" class="mt-1 text-sm/6 text-gray-400 text-red-400 hover:text-blue-400 line-clamp-2">Delete Note</button>
        <button type="button" id="cancel-button" class="mt-1 text-sm/6 text-gray-400 text-white-400 hover:text-blue-400 line-clamp-2 hidden">Cancel</button>
        <button id="delete-selected-button" type="submit" class="mt-1 text-sm/6 text-gray-400 text-red-400 hover:text-blue-400 line-clamp-2 hidden">Delete Selected</button>
      </form>







    </div>
  </main>
</div>
<script src="/js/viewnotes.js"></script>
</body>

</html>