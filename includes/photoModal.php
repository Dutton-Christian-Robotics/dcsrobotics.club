<div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoModalLabel" aria-hidden="true" style="--bs-modal-width: fit-content;">
	<div class="modal-dialog modal-dialog-centered" style="width:fit-content;">
		<div class="modal-content">
			<div class="modal-body d-flex justify-content-center align-items-center gap-2 flex-column">
				<img src="" xclass="w-100" style="max-height:calc(100vh - 8rem);"/>
				<span id="photo-caption" class="text-black-50 fst-italic"></span>
			</div>
			<div class="modal-footer border-top justify-content-between">
				<div>
					<div id="photo-modal-nav" class="d-none gap-1 align-items-center text-secondary">
						<i class="fa-solid fa-chevron-left"></i>
						<div id="photo-modal-current"></div>
						<div>/</div>
						<div id="photo-modal-max"></div>
						<i class="fa-solid fa-chevron-right"></i>
					</div>
				</div>
				<a class="d-flex align-items-center gap-1 text-decoration-none text-secondary cursor-pointer" data-bs-dismiss="modal"><span>Close</span><i class="fa-light fa-times fa-lg"></i></a>
			</div>

		</div>
		
	</div>
</div>
<script type="module">
	(() => {
		const photoModal = document.getElementById('photoModal')
		const modalImage = photoModal.querySelector('img')
		const modalImageCaption = document.getElementById('photo-caption')
		const photoCurrent = document.getElementById('photo-modal-current');
		const photoMax = document.getElementById('photo-modal-max');


		const setPhoto = (n) => {
			const photos = photoModal.photoList;
			
			modalImage.src = `${photoModal.photoPrefix}${photos[n - 1].filename}`;
			modalImageCaption.innerText = photos[n - 1].caption;
			photoCurrent.innerHTML = `${n}`;

		}

		document.querySelector('#photoModal i.fa-chevron-left').addEventListener('click', () => {

			let current = +(photoCurrent.innerText);
			let max = +(photoMax.innerText);

			if (current == 1) {
				current = max;
			} else {
				current--;	
			}
			
			setPhoto(current);
		});

		document.querySelector('#photoModal i.fa-chevron-right').addEventListener('click', () => {

			let current = +(photoCurrent.innerText);
			let max = +(photoMax.innerText);

			if (current == max) {
				current = 1;
			} else {
				current++;	
			}
			setPhoto(current);
		});

		photoModal.addEventListener('show.bs.modal', (event) => {
			const link = event.relatedTarget
			const img = link.querySelector('img');
			const modalNav = document.querySelector('#photo-modal-nav');
			// const photoCurrent = document.querySelector('#photo-modal-current');
			// const photoMax = document.querySelector('#photo-modal-max');
			let url, caption;
			
			const photosAttr = link.getAttribute('data-photos');
			if (!!photosAttr) {
				const prefix = link.getAttribute('data-photos-prefix');
				photoModal.photoPrefix = prefix;
				
				photoModal.photoList = JSON.parse(decodeURI(photosAttr));
				url = `${prefix}${photoModal.photoList[0].filename}`;
				caption = photoModal.photoList[0].caption;
				if (photoModal.photoList.length > 1) {
					modalNav.classList.remove('d-none');
					modalNav.classList.add('d-flex');
					// photoCurrent.innerText = "1";
					photoMax.innerText = photoModal.photoList.length;
				} else {
					modalNav.classList.remove('d-flex');
					modalNav.classList.add('d-none');					
				}
				setPhoto(1);

			} else {
				photoModal.photoList = null;
				modalNav.classList.add('d-none');
				modalNav.classList.remove('d-flex');
				
				
				if (!!img) {
					url = img.getAttribute('src');
				} else {
					url = link.getAttribute('data-photo-url');
				}
				caption = link.getAttribute('data-photo-caption');

				modalImage.src = url;
				modalImageCaption.innerText = caption;
			}			
		})
	})();
	
</script>
