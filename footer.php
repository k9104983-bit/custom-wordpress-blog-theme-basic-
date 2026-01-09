<footer>
  <div class="footer-widgets">
    <?php if ( is_active_sidebar('footer-1') ) : ?>
      <?php dynamic_sidebar('footer-1'); ?>
    <?php endif; ?>
  </div>

  <p>© <?php echo date('Y'); ?> My Practice Theme</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
