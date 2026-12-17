document.addEventListener("DOMContentLoaded", function () {
    // PREVIEW AVATAR
    const avatarInput = document.getElementById("sellerAvatarInput");
    const avatarPreview = document.getElementById("sellerAvatarPreview");
    const avatarPlaceholder = document.getElementById(
        "sellerAvatarPlaceholder",
    );

    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener("change", function () {
            const file = this.files[0];

            if (!file) return;

            if (!file.type.startsWith("image/")) {
                alert("Please select a valid image.");
                this.value = "";
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                avatarPreview.src = event.target.result;
                avatarPreview.hidden = false;

                if (avatarPlaceholder) {
                    avatarPlaceholder.style.display = "none";
                }
            };

            reader.readAsDataURL(file);
        });
    }

    // PREVIEW BANNER OFFICIAL STORE
    const bannerInput = document.getElementById("sellerBannerInput");
    const bannerPreview = document.getElementById("sellerBannerPreview");
    const bannerPlaceholder = document.getElementById(
        "sellerBannerPlaceholder",
    );

    if (bannerInput && bannerPreview) {
        bannerInput.addEventListener("change", function () {
            const file = this.files[0];

            if (!file) return;

            if (!file.type.startsWith("image/")) {
                alert("Please select a valid image.");
                this.value = "";
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                bannerPreview.src = event.target.result;
                bannerPreview.hidden = false;

                if (bannerPlaceholder) {
                    bannerPlaceholder.style.display = "none";
                }
            };

            reader.readAsDataURL(file);
        });
    }
});
