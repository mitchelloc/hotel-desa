</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        var toggleBtn = document.getElementById('sidebarToggleBtn');
        var body = document.body;

        if (localStorage.getItem('sidebar-toggled') === 'true') {
            body.classList.add('sidebar-toggled');
        }

        toggleBtn.addEventListener('click', function () {
            body.classList.toggle('sidebar-toggled');

            if (body.classList.contains('sidebar-toggled')) {
                localStorage.setItem('sidebar-toggled', 'true');
            } else {
                localStorage.setItem('sidebar-toggled', 'false');
            }
        });

    });
</script>
</body>

</html>