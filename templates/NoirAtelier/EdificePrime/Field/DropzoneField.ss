<% require css('noiratelier/edificeprime: javascript/vendor/dropzone/dropzone.min.css') %>
<% require css('noiratelier/edificeprime: javascript/vendor/dropzone/basic.min.css') %>
<% require css('noiratelier/edificeprime: javascript/vendor/dropzone/wunderzone.css') %>
<% require javascript('noiratelier/edificeprime: javascript/vendor/dropzone/dropzone.min.js') %>
<input id="{$ID}_IDs" type="hidden" name="$Name" value="$Value" <% if $Required %>required<% end_if %>>
<div id="$ID" class="dropzone <% if $Multiple %>multiple<% end_if %>">
	<div class="dz-default dz-message"><%t Dropzone.dictDefaultMessage 'Datei(en) herziehen oder hier klicken' %></div>
</div>
<script>
	Dropzone.autoDiscover = false;

	if (typeof window.getFileThumbnail === 'undefined') {
		window.getFileThumbnail = (filename) => {
			if (filename.match(/\.doc|\.docx/)) {
				return "$MimeIconPath('word')";
			} else if (filename.match(/\.xls|\.xlsx|\.csv/)) {
				return "$MimeIconPath('excel')";
			} else if (filename.match(/\.ppt|\.pptx/)) {
				return "$MimeIconPath('powerpoint')";
			} else if (filename.match(/\.mov|\.mp4|\.wmv|\.webm|\.ogg/)) {
				return "$MimeIconPath('video')";
			} else if (filename.match(/\.pdf/)) {
				return "$MimeIconPath('pdf')";
			} else if (filename.match(/\.zip|\.tar|\.gz/)) {
				return "$MimeIconPath('zip')";
			} else if (filename.match(/\.htm|\.html|\.php|\.js|\.java|\.css|\.sh|\.bat/)) {
				return "$MimeIconPath('source')";
			} else if (filename.match(/\.mp3/)) {
				return "$MimeIconPath('audio')";
			} else if (filename.match(/\.txt/)) {
				return "$MimeIconPath('document')";
			} else {
				return "$MimeIconPath('file')";
			}
		}
	}

	window.addEventListener('load', function () {
		const dropzone_$ID = new Dropzone("div#$ID", {
			init: function () {
				<% if $Files %>
					<% loop $Files %>
						this.displayExistingFile(
								{name: "$Title", size: $AbsoluteSize, recordId: $ID, isMock: true},
								window.getFileThumbnail("$Filename"),
								null,
								null,
								true
						);
					<% end_loop %>
				<% end_if %>
				<% if $Images %>
					<% loop $Images %>
						this.displayExistingFile(
								{name: "$Title", size: $AbsoluteSize, recordId: $ID, isMock: true},
								"$Fill(100,100).AbsoluteURL",
								null,
								null,
								false
						);
					<% end_loop %>
				<% end_if %>

				if (this.options.maxFiles !== null) {
					this.options.maxFiles = this.options.maxFiles - $FileCount;
				}

				this.on('success', (file, fileID) => {
					if (this.options.maxFiles === 1) {
						document.getElementById('{$ID}_IDs').value = fileID;
					} else {
						let values = document.getElementById('{$ID}_IDs').value.split(';');
						values.push(fileID);
						document.getElementById('{$ID}_IDs').value = values.join(';');
					}
					file.name = file.upload.filename;
					file.recordId = fileID;
				});

				this.on('removedfile', (file) => {
					let values = document.getElementById('{$ID}_IDs').value.split(';').filter((id) => parseInt(id) !== file.recordId);
					document.getElementById('{$ID}_IDs').value = values.length ? values.join(';') : '0';
					if (this.options.maxFiles !== null && file.isMock) {
						this.options.maxFiles = this.options.maxFiles + 1;
					}
				});

				this.on('queuecomplete', () => {
					this.element.closest('form').querySelectorAll("input[type='submit']").forEach((button) => {
						button.classList.remove('btn-disabled');
						button.disabled = false;
					});
				});

				this.on('addedfile', (file) => {
					file.isMock = false;
					this.element.closest('form').querySelectorAll("input[type='submit']").forEach((button) => {
						button.classList.add('btn-disabled');
						button.disabled = true;
					});

					this.emit("thumbnail", file, window.getFileThumbnail(file.name));
				});

				this.on("maxfilesexceeded", (file) => {
					this.removeFile(file);
				});
			},
			url: "$UploadURL",
			addRemoveLinks: true,
			maxFilesize: $MaxFileSize,
			thumbnailWidth: 100,
			thumbnailHeight: 100,
			maxFiles: $MaxFiles,
			acceptedFiles: '$AcceptedFiles',
			timeout: $Timeout,
			//Translations
			dictDefaultMessage: "<%t DropzoneField.dictDefaultMessage 'Datei(en) herziehen oder hier klicken.' %>",
			dictFallbackMessage: "<%t DropzoneField.dictFallbackMessage 'Ihr Browser wird nicht unterstützt.' %>",
			dictFallbackText: null,
			dictFileTooBig: "<%t DropzoneField.dictFileTooBig 'Maximale Dateigröße überschritten!' %>",
			dictInvalidFileType: "<%t DropzoneField.dictInvalidFileType 'Ungültiger Dateityp!' %>",
			dictResponseError: "<%t DropzoneField.dictResponseError 'Serverfehler:' %> {{statusCode}}",
			dictCancelUpload: "<%t DropzoneField.dictCancelUpload 'Abbrechen' %>",
			dictUploadCanceled: "<%t DropzoneField.dictUploadCanceled 'Abgebrochen!' %>",
			dictCancelUploadConfirmation: "<%t DropzoneField.dictCancelUploadConfirmation 'Sind Sie sicher dass Sie den Upload abbrechen wollen?' %>",
			dictRemoveFile: "<%t DropzoneField.dictRemoveFile 'Entfernen' %>",
			dictMaxFilesExceeded: "<%t DropzoneField.dictMaxFilesExceeded 'Maximale Dateianzahl überschritten. Maximale Dateien:' %> {{maxFiles}}",
		});
	});
</script>
