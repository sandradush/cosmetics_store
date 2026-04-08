// Form validation
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 3 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 300);
        }, 3000);
    });
    
    // Product form validation
    const productForm = document.querySelector('form[enctype="multipart/form-data"]');
    if (productForm && window.location.pathname.includes('add_product')) {
        productForm.addEventListener('submit', function(e) {
            const name = document.querySelector('[name="name"]').value.trim();
            const price = document.querySelector('[name="price"]').value;
            
            if (name === '') {
                e.preventDefault();
                alert('Product name is required');
            }
            
            if (price <= 0) {
                e.preventDefault();
                alert('Price must be greater than 0');
            }
        });
    }
    
    // Search functionality
    const searchInput = document.querySelector('.search-form input');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.form.submit();
            }
        });
    }
});