<style>
#modal_camera .camera-video,
#modal_camera #video,
#modal_camera #photo {
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(15, 23, 42, .12);
  width: 100%;
  max-width: 320px;
  height: 240px;
  object-fit: cover;
  background: #0f172a;
}

#modal_camera #canvas {
  display: none;
}

#modal_camera .camera,
#modal_camera .output {
  width: 100%;
  max-width: 340px;
  margin: 0 auto;
  text-align: center;
}

#modal_camera #startbutton {
  display: inline-block;
  position: relative;
  margin: -42px auto 0;
  padding: 6px 16px;
  border-radius: 6px;
  background-color: rgba(16, 185, 129, 0.9);
  border: 1px solid rgba(255, 255, 255, 0.85);
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
  font-size: 14px;
  font-weight: 600;
  color: #fff;
  cursor: pointer;
}

#modal_camera .contentarea {
  font-size: 15px;
  width: 100%;
}

.camera-success-alert .swal2-icon:not(.swal2-success) {
	display: none !important;
}
</style>

<div class="modal fade" id="modal_camera" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="modalCameraTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCameraTitle">
                    <i class="fa-solid fa-camera me-2 text-primary" aria-hidden="true"></i>Ambil Gambar
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="form_capture" method="post" data-action="" data-id="" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div id="form_capture_message"></div>
                    <div class="form-row">
						<div class="col-md-12 is_camera">
							<div class="position-relative form-group">
								<label for="video" class="">Camera</label>
								<div>
									<div class="row contentarea">
										<div class="col">
											<div class="camera">
												<video id="video" aria-label="Pratinjau kamera anggota">Video stream not available.</video>
																								<button id="startbutton" type="button" aria-label="Ambil foto dari kamera">Capture</button>
											</div>
											<canvas id="canvas" role="img" aria-label="Hasil foto dari kamera"></canvas>
										</div>
										<div class="col">
											<div class="output">
												<img id="photo" alt="Hasil foto anggota dari kamera">
												<input type="hidden" name="camera_image" id="camera_image" value=""> <br>
												<small class="text-muted">Hasil capture yang akan diupload</small>
											</div>
										</div>
									</div>
								</div>
							</div>
							</div>
                    </div>
                </div>
                <div class="modal-footer">
					<input type="hidden" name="capture_id" id="capture_id" value="">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary" name="submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?=$this->section('script');?>
<script>
	$(document).ready(function() {
		var width = 350;    // We will scale the photo width to this
		var height = 0;     // This will be computed based on the input stream

		var streaming = false;

		var video = null;
		var canvas = null;
		var photo = null;
		var startbutton = null;

		function startup() {
			video = document.getElementById('video');
			canvas = document.getElementById('canvas');
			photo = document.getElementById('photo');
			camera_image = document.getElementById('camera_image');
			
			startbutton = document.getElementById('startbutton');

			navigator.mediaDevices.getUserMedia({video: true, audio: false})
			.then(function(stream) {
				video.srcObject = stream;
				video.play();
			})
			.catch(function(err) {
				$('#form_capture_message').html('Kamera tidak dapat diakses. Periksa izin kamera browser.');
			});

			video.addEventListener('canplay', function(ev){
				if (!streaming) {
					height = video.videoHeight / (video.videoWidth/width);
				
					if (isNaN(height)) {
						height = width / (4/3);
					}
				
					video.setAttribute('width', width);
					video.setAttribute('height', height);
					canvas.setAttribute('width', width);
					canvas.setAttribute('height', height);
					streaming = true;
				}
			}, false);

			startbutton.addEventListener('click', function(ev){
				takepicture();
				ev.preventDefault();
			}, false);
			
			clearphoto();
		}

		function clearphoto() {
			var context = canvas.getContext('2d');
			context.fillStyle = "#AAA";
			context.fillRect(0, 0, canvas.width, canvas.height);

			var data = canvas.toDataURL('image/png');
			photo.setAttribute('src', data);
		}

		function takepicture() {
			var context = canvas.getContext('2d');
			if (width && height) {
				canvas.width = width;
				canvas.height = height;
				context.drawImage(video, 0, 0, width, height);
				
				var data = canvas.toDataURL('image/png');
				photo.setAttribute('src', data);
				camera_image.setAttribute('value', data);

			} else {
				clearphoto();
			}
		}

		// window.addEventListener('load', startup, false);

		// Event handler removed - modal initialization is now handled in list.php
		// This prevents duplicate initialization and event conflicts

		// Hilangkan fokus sebelum Bootstrap memberi aria-hidden="true" saat modal ditutup
		$('#modal_camera').on('hide.bs.modal', function() {
			if (document.activeElement && this.contains(document.activeElement)) {
				document.activeElement.blur();
			}
		});

		$('#form_capture').submit(function(e) {
			e.preventDefault();
			var formEl = $(this);
			var csrfFieldName = '<?= csrf_token() ?>';

			$('.loading').show();

			$.getJSON('<?= base_url('anggota/csrf_token') ?>')
				.done(function(csrfRes) {
					var freshToken = (csrfRes && csrfRes.csrfHash)
						? csrfRes.csrfHash
						: formEl.find('input[name="' + csrfFieldName + '"]').val();
					formEl.find('input[name="' + csrfFieldName + '"]').val(freshToken);

					var data_post = formEl.serializeArray();

					$.ajax({
							url: "<?= base_url('api/anggota/capture_file') ?>",
							type: 'POST',
							dataType: 'json',
							data: data_post,
						})
						.done(function(res) {
							if (res.status === 201) {
								$('#modal_camera').modal('hide');
								Swal.fire({
									title: 'Berhasil',
									text: 'Foto berhasil disimpan',
									icon: 'success',
									customClass: 'camera-success-alert',
									showConfirmButton: false,
									timer: 3000
								}).then(function() {
									if (typeof t !== 'undefined') t.ajax.reload(null, false);
								});
							} else {
								$('#form_capture_message').html(res.messages.error);
							}
						})
						.fail(function() {
							$('#form_capture_message').html('Foto gagal disimpan. Silakan coba lagi.');
						})
						.always(function() {
							$('.loading').hide();
						});
				})
				.fail(function() {
					$('.loading').hide();
					$('#form_capture_message').html('Token keamanan gagal diperbarui. Muat ulang halaman, lalu coba lagi.');
				});

			return false;
		});
	});
</script>
<?=$this->endSection('script');?>
