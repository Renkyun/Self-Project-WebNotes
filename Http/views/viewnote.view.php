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

            <form action="/delete" method="POST">
              <input type="hidden" name="deleteId[]" value="<?= $note['id'] ?>">
              <p class="mt-1 text-sm/6 text-gray-400">
                <?= $note['body'] ?>
              </p>
              <br>
              <button type="submit" class="hover:text-red-400">Delete</button>
            </form>

          </dd>
        </div>
      </div>







    </div>
  </main>
</div>

</body>

</html>