<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape(isset($title) ? $title : 'Login'); ?> &middot; Student Management</title>
	<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/bootstrap-icons/bootstrap-icons.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/custom.css'); ?>">
	<style>
		.login-wrap { min-height: 100vh; background: linear-gradient(160deg, var(--sms-navy) 0%, var(--sms-navy-soft) 100%); }
		.login-card { max-width: 420px; width: 100%; }
	</style>
</head>
<body>
<main class="login-wrap d-flex align-items-center justify-content-center px-3 py-4">
	<div class="card login-card shadow">
		<div class="card-body p-4 p-sm-5">
			<div class="text-center mb-4">
				<span class="brand-mark d-flex mx-auto mb-3"><i class="bi bi-mortarboard-fill"></i></span>
				<h1 class="h4 fw-bold mb-1">Student Management</h1>
				<p class="text-secondary small mb-0">Masuk dengan NIM dan password Anda.</p>
			</div>

			<?php if ($this->session->flashdata('error')): ?>
				<div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
					<i class="bi bi-exclamation-triangle-fill mt-1"></i>
					<div><?= html_escape($this->session->flashdata('error')); ?></div>
				</div>
			<?php endif; ?>

			<form action="<?= site_url('auth/login'); ?>" method="post" class="needs-validation" novalidate>
				<div class="mb-3">
					<label for="nim" class="form-label">NIM</label>
					<div class="input-group">
						<span class="input-group-text"><i class="bi bi-person"></i></span>
						<input type="text" class="form-control" id="nim" name="nim" inputmode="numeric"
							autocomplete="username" required autofocus>
						<div class="invalid-feedback">NIM wajib diisi.</div>
					</div>
				</div>
				<div class="mb-4">
					<label for="password" class="form-label">Password</label>
					<div class="input-group">
						<span class="input-group-text"><i class="bi bi-lock"></i></span>
						<input type="password" class="form-control" id="password" name="password"
							autocomplete="current-password" required>
						<div class="invalid-feedback">Password wajib diisi.</div>
					</div>
				</div>
				<button type="submit" class="btn btn-primary w-100">
					<i class="bi bi-box-arrow-in-right me-1"></i> Login
				</button>
			</form>
		</div>
	</div>
</main>
<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/app.js'); ?>"></script>
</body>
</html>
