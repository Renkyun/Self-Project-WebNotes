<?php
require BASE_PATH . 'Http/partials/toppage.php';
require BASE_PATH . 'Http/partials/header.php';
require BASE_PATH . 'Http/partials/nav.php';

?>

<div class="min-h-full bg-gray-900">
  <main class="mx-auto max-w-4xl px-6 py-10">

    <div class="rounded-xl border border-gray-700 bg-gray-800 shadow-lg p-6">

      <!-- View Mode -->
      <div id="delete-form">

        <p class="whitespace-pre-wrap break-words text-gray-200 text-base leading-7">
          <?= htmlspecialchars($note['body']) ?>
        </p>

        <div class="mt-8 flex items-center gap-3">

          <a
            href="/view"
            class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-medium text-white hover:bg-gray-600 transition">
            ← Back
          </a>

          <button
            id="edit-button"
            type="button"
            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-500 transition">
            Edit
          </button>

          <form action="/delete" method="POST">
            <input type="hidden" name="deleteId[]" value="<?= $note['id'] ?>">
            <button
              type="submit"
              class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-500 transition">
              Delete
            </button>
          </form>

        </div>

      </div>

      <!-- Edit Mode -->
      <form
        id="update-form"
        action="/update"
        method="POST"
        class="hidden">

        <input type="hidden" name="id" value="<?= $note['id'] ?>">

        <textarea
          name="body"
          rows="12"
          class="w-full rounded-lg border border-gray-700 bg-gray-900 p-4 text-gray-200 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($note['body']) ?></textarea>

        <div class="mt-6 flex gap-3">

          <button
            type="submit"
            class="rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-500 transition">
            Save
          </button>

          <button
            id="cancel-button"
            type="button"
            class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-medium text-white hover:bg-gray-600 transition">
            Cancel
          </button>

        </div>

      </form>

    </div>

  </main>
</div>
<script src="/js/viewnote.js" defer></script>
</body>

</html>