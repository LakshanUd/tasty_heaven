
const deleteButtons = document.querySelectorAll('.dltbtn');
const popupOverlay = document.getElementById('popupOverlay');
const confirmDelete = document.getElementById('confirmDelete');
const cancelDelete = document.getElementById('cancelDelete');

let recipeIdToDelete = null;


deleteButtons.forEach(button => {
    button.addEventListener('click', () => {
        recipeIdToDelete = button.getAttribute('data-recipe-id');
        popupOverlay.style.display = 'flex';
    });
});


confirmDelete.addEventListener('click', () => {
    popupOverlay.style.display = 'none';

    let redirectUrl = '';

    if (userName === 'p') {
        redirectUrl = `deletePrRecipe.php?recipe_id=${encodeURIComponent(recipeIdToDelete)}`;
    } else if (userName === 'r') {
        redirectUrl = `deleteUrecipe.php?recipe_id=${encodeURIComponent(recipeIdToDelete)}`;
    } else if (userName === 'c') {
        redirectUrl = `deleteChefRecipe.php?recipe_id=${encodeURIComponent(recipeIdToDelete)}`;
    } else if (userName === 'm') {
        redirectUrl = `deleteFAQ.php?faq_id=${encodeURIComponent(recipeIdToDelete)}`;
    } else if (userName === 'a') {
        redirectUrl = `deleteUser.php?user_id=${encodeURIComponent(recipeIdToDelete)}`;
    } else {
        // Handle unknown user type
        alert('Unknown user type. Cannot perform deletion.');
        return;
    }

    // Redirect to the appropriate deletion page
    window.location.href = redirectUrl;
});


cancelDelete.addEventListener('click', () => {
    popupOverlay.style.display = 'none';
    recipeIdToDelete = null;
});


function confirmDeleteChef(chef_id) {
    var userConfirmed = confirm('Are you sure you want to delete this chef?');
    if (userConfirmed) {
        window.location.href = 'deleteCH.php?chef_id=' + chef_id;
    }
}

function confirmDeleteCM(cm_id) {
    var userConfirmed = confirm('Are you sure you want to delete this CM?');
    if (userConfirmed) {
        window.location.href = 'deleteCM.php?cm_id=' + cm_id;
    }
}

