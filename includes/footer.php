</div>
<script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>
<script>
// Mobile menu toggle
const menuToggle = document.getElementById('menuToggle');
const navMenu = document.getElementById('navMenu');
if (menuToggle && navMenu) {
    menuToggle.addEventListener('click', function() {
        navMenu.classList.toggle('hidden');
        navMenu.classList.toggle('flex');
    });
}
</script>
</body>
</html>