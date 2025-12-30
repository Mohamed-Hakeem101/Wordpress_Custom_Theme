<script>
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.site-nav');

  toggle.addEventListener('click', () => {
    nav.classList.toggle('active');
  });
</script>



<footer class="site-footer">
  <p>Created by Hakeem</p>
  <p>© <?php echo date('Y'); ?></p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
