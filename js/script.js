document.addEventListener('DOMContentLoaded', () => {
    // Light / Dark Mode Toggle Setup
    const themeBtn = document.getElementById('theme-toggle');
    const savedTheme = localStorage.getItem('theme') || 'light';
    
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);

    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });
    }

    function updateThemeIcon(theme) {
        if (themeBtn) {
            themeBtn.innerHTML = theme === 'light' ? '🌙' : '☀️';
        }
    }
});

// Modal Logic
function openModal(type) {
    const modal = document.getElementById('transactionModal');
    const typeInput = document.getElementById('modal-type');
    const modalTitle = document.getElementById('modal-title');
    const categorySelect = document.getElementById('modal-category');

    modal.style.display = 'flex';
    typeInput.value = type;
    modalTitle.innerText = 'Add ' + (type === 'income' ? 'Income' : 'Expense');

    // Dynamic Category Loading
    categorySelect.innerHTML = '';
    const incomeCategories = ['Salary', 'Pocket Money', 'Freelancing', 'Gift', 'Other'];
    const expenseCategories = ['Food', 'Travel', 'Shopping', 'Bills', 'Education', 'Entertainment', 'Healthcare', 'Other'];

    const categories = type === 'income' ? incomeCategories : expenseCategories;
    categories.forEach(cat => {
        const option = document.createElement('option');
        option.value = cat;
        option.textContent = cat;
        categorySelect.appendChild(option);
    });
}

function closeModal() {
    document.getElementById('transactionModal').style.display = 'none';
}