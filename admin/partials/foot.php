    </main>
  </div><!-- /admin-main -->
</div><!-- /admin-shell -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= BASE_URL ?>/admin/assets/js/admin.js?v=20260629"></script>
<?php if (!empty($pageScript)): ?>
  <script src="<?= BASE_URL ?>/admin/assets/js/<?= e($pageScript) ?>?v=20260629"></script>
<?php endif; ?>
</body>
</html>
