<?php
require BASE_PATH . 'Http/partials/toppage.php';
require BASE_PATH . 'Http/partials/header.php';
require BASE_PATH . 'Http/partials/nav.php';

?>

<div class="min-h-full">



  <main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">



      <form method="POST" action="/create">
        <div class=" col-span-full">
          <label for="note" class="block text-sm/6 font-medium text-white">Create Note</label>
          <div class="mt-2">
            <textarea id="about" name="note" rows="3" placeholder="Create Note" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6"></textarea>
            <div class="mt-6 flex items-center justify-end gap-x-6">
              <button type="button" class="text-sm/6 font-semibold text-white">Cancel</button>
              <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Save</button>
            </div>
          </div>
      </form>








    </div>
  </main>
</div>

</body>

</html>