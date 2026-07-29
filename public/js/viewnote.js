const editButton = document.getElementById('edit-button');
const updateForm = document.getElementById('update-form');
const deleteForm = document.getElementById('delete-form');
const cancelButton = document.getElementById('cancel-button');

//VIEWNOTE.VIEW.PHP

editButton.addEventListener('click', ()=>{
  updateForm.classList.remove('hidden');
  deleteForm.classList.add('hidden');
});

cancelButton.addEventListener('click', ()=>{
  updateForm.classList.add('hidden');
  deleteForm.classList.remove('hidden');
})

