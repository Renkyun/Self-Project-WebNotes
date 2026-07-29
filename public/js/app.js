console.log('app.js loaded');
const deleteButton = document.getElementById('delete-button');
const cancelButton = document.getElementById('cancel-button');
const deleteSelectedButton = document.getElementById('delete-selected-button');
const checkBoxes = document.querySelectorAll('.delete-checkbox');

deleteButton.addEventListener('click', ()=> {
  deleteButton.classList.add('hidden');
  deleteSelectedButton.classList.remove('hidden');
  checkBoxes.forEach((checkbox) => {
    checkbox.classList.remove('hidden')
    checkbox.checked = false;
  }); 
  cancelButton.classList.remove('hidden');
});

cancelButton.addEventListener('click', ()=>{
  deleteButton.classList.remove('hidden');
  deleteSelectedButton.classList.add('hidden');
  cancelButton.classList.add('hidden');
  checkBoxes.forEach((checkbox)=>{
    checkbox.classList.add('hidden');
    checkbox.checked = false;
  })
});