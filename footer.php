</div>

<div class="footer">
© 2026 Hostel Management System
</div>

<script>
function toggleTheme(){
    document.body.classList.toggle("dark-mode");

    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("theme","dark");
    } else {
        localStorage.setItem("theme","light");
    }
}

// Load saved theme
window.onload = function(){
    if(localStorage.getItem("theme") === "dark"){
        document.body.classList.add("dark-mode");
    }
}
</script>

</body>
</html>