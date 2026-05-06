<?php
// includes/footer.php
?>
    </main>
    <footer>
        <div class="container">
            &copy; <?php echo date("Y"); ?> KEC Connect. All rights reserved. Developed for Alumni Mentorship Initiative.
        </div>
    </footer>
    <script>
        // Optional: Simple script to ensure smooth scrolling
        document.addEventListener('DOMContentLoaded', () => {
            if (document.getElementById('message-area')) {
                document.getElementById('message-area').scrollTop = document.getElementById('message-area').scrollHeight;
            }
        });
    </script>
</body>
</html>
<?php 
// Close the database connection at the very end of the page if it wasn't closed by a process script
if (isset($conn) && $conn) {
    $conn->close();
}
?>