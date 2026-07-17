<?php
require BASE_PATH . 'Http/partials/toppage.php';
require BASE_PATH . 'Http/partials/header.php';
require BASE_PATH . 'Http/partials/nav.php';

?>

<div class="min-h-full">



  <main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">


      <!-- BODY -->




      <header class="bg-gray-900">
        <nav aria-label="Global" class="mx-auto flex max-w-7xl items-center justify-between p-6 lg:px-8">
          <div class="flex lg:flex-1">
          </div>
          <div class="flex lg:flex">
          </div>
          <el-popover-group class="flex lg:flex lg:gap-x-12">
            <div class="relative">
            </div>
            <a href="/create" class="text-sm/6 font-semibold text-white hover:bg-gray-700 hover:scale-105 transition-transform duration-300">Create Note</a>
            <a href="/view" class="text-sm/6 font-semibold text-white hover:bg-gray-700 hover:scale-105 transition-transform duration-300">View Notes</a>
            <a href="/delete" class="text-sm/6 font-semibold text-white hover:bg-gray-700 hover:scale-105 transition-transform duration-300">Delete Notes</a>
          </el-popover-group>
          <div class="flex lg:flex lg:flex-1 lg:justify-end">

          </div>
        </nav>

      </header>





    </div>
  </main>
</div>

</body>

</html>