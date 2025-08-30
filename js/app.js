$(document).ready(function () {
  $(".sidebarApp").hover(
    function () {
      //find the image in the container
      $(".addOver").addClass("over");
    },
    function () {
      //find the image in the container
      $(".addOver").removeClass("over");
    }
  );
});

function onUploadFilePreviewCard(myFile, id) {
  let file = myFile.files[0];
  const uploadFileBox = document.getElementById(id);

  uploadFileBox.classList.add("filePreview");
  uploadFileBox.classList.remove("uploadFileBox");

  uploadFileBox.innerHTML = `
        <div class="filePreview" style="width: 100%">
            <div class="icon">
                <img src="/hrm/src/icons/folder.svg" alt="" />
            </div>
            <div class="info flex align between">
                <div>
                    <h4>${file.name}</h4>
                    <p>${file.size}Kb</p>
                </div>
                <div class="flex align gap-3">
                    <img src="/hrm/src/icons/view.svg" class="iconImg" />
                    <img src="/hrm/src/icons/all/delete.svg" class="iconImg" />
                </div>
            </div>
        </div>
    `;

  console.log(uploadFileBox, file);
}
