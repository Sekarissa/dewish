document.addEventListener("DOMContentLoaded", function () {
    /* =========================================
       1. GENERAL STORAGE
    ========================================= */

    const USER_ID = window.DEWISH_USER_ID;

    const CART_KEY = USER_ID
        ? `dewish_cart_user_${USER_ID}`
        : "dewish_cart_guest";

    const WISHLIST_KEY = USER_ID
        ? `dewish_wishlist_user_${USER_ID}`
        : "dewish_wishlist_guest";

    function getCart() {
        try {
            return JSON.parse(localStorage.getItem(CART_KEY)) || [];
        } catch {
            return [];
        }
    }

    function saveCart(cart) {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
    }

    function getWishlist() {
        try {
            return JSON.parse(localStorage.getItem(WISHLIST_KEY)) || [];
        } catch {
            return [];
        }
    }

    function saveWishlist(items) {
        localStorage.setItem(WISHLIST_KEY, JSON.stringify(items));
    }

    function rupiah(value) {
        return "Rp" + Number(value || 0).toLocaleString("id-ID");
    }

    function escapeHTML(value) {
        return String(value ?? "").replace(
            /[&<>"']/g,
            (char) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;",
                })[char],
        );
    }

    /* =========================================
   DEWISH LOGIN MODAL
========================================= */

    const loginModal = document.getElementById("dewLoginModal");
    const loginModalMessage = document.getElementById("dewLoginModalMessage");

    function openLoginModal(
        message = "Sign in first to enjoy your beauty shopping experience.",
    ) {
        if (!loginModal) {
            console.error("DEWISH Login Modal tidak ditemukan di layout.");
            return;
        }

        if (loginModalMessage) {
            loginModalMessage.textContent = message;
        }

        loginModal.classList.add("is-active");
        document.body.style.overflow = "hidden";
    }

    function closeLoginModal() {
        if (!loginModal) return;

        loginModal.classList.remove("is-active");
        document.body.style.overflow = "";
    }

    if (loginModal) {
        loginModal
            .querySelectorAll("[data-close-login-modal]")
            .forEach((button) => {
                button.addEventListener("click", closeLoginModal);
            });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                closeLoginModal();
            }
        });
    }

    /* =========================================
       2. MOBILE MENU
    ========================================= */

    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");

    if (menuToggle && navLinks) {
        menuToggle.addEventListener("click", function () {
            navLinks.classList.toggle("active");

            const isOpen = navLinks.classList.contains("active");

            menuToggle.textContent = isOpen ? "×" : "☰";
            menuToggle.setAttribute("aria-expanded", isOpen);
        });

        navLinks.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", function () {
                navLinks.classList.remove("active");
                menuToggle.textContent = "☰";
                menuToggle.setAttribute("aria-expanded", "false");
            });
        });
    }

    /* =========================================
       3. HERO AUTO SLIDER
    ========================================= */

    const slides = document.querySelectorAll(".hero-slide");
    const dots = document.querySelectorAll(".hero-dot");
    const prevButton = document.getElementById("heroPrev");
    const nextButton = document.getElementById("heroNext");

    let currentSlide = 0;
    let sliderInterval;

    function showSlide(index) {
        if (!slides.length) return;

        currentSlide = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            slide.classList.toggle("active", i === currentSlide);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle("active", i === currentSlide);
        });
    }

    function startSlider() {
        if (slides.length <= 1) return;

        clearInterval(sliderInterval);

        sliderInterval = setInterval(() => {
            showSlide(currentSlide + 1);
        }, 4000);
    }

    if (slides.length) {
        showSlide(0);
        startSlider();

        nextButton?.addEventListener("click", () => {
            showSlide(currentSlide + 1);
            startSlider();
        });

        prevButton?.addEventListener("click", () => {
            showSlide(currentSlide - 1);
            startSlider();
        });

        dots.forEach((dot, index) => {
            dot.addEventListener("click", () => {
                showSlide(index);
                startSlider();
            });
        });
    }

    /* =========================================
       4. SHOP SEARCH, FILTER & SORT
    ========================================= */

    const productGrid = document.querySelector(".product-grid");

    const productSearch = document.getElementById("shopSearch");
    const categoryFilter = document.getElementById("categoryFilter");
    const brandFilter = document.getElementById("brandFilter");
    const sortFilter = document.getElementById("sortFilter");
    const minPrice = document.getElementById("minPrice");
    const maxPrice = document.getElementById("maxPrice");

    function filterProducts() {
        if (!productGrid) return;

        const cards = Array.from(productGrid.querySelectorAll(".product-card"));

        const searchValue = (productSearch?.value || "").toLowerCase();
        const categoryValue = (categoryFilter?.value || "").toLowerCase();
        const brandValue = (brandFilter?.value || "").toLowerCase();

        const min = Number(minPrice?.value || 0);
        const max = Number(maxPrice?.value || Infinity);

        cards.forEach((card) => {
            const name = (card.dataset.name || card.textContent).toLowerCase();
            const brand = (card.dataset.brand || "").toLowerCase();
            const category = (card.dataset.category || "").toLowerCase();
            const price = Number(card.dataset.price || 0);

            const matchesSearch =
                name.includes(searchValue) || brand.includes(searchValue);

            const matchesCategory =
                !categoryValue || category === categoryValue;

            const matchesBrand = !brandValue || brand === brandValue;

            const matchesPrice = price >= min && price <= max;

            card.style.display =
                matchesSearch && matchesCategory && matchesBrand && matchesPrice
                    ? ""
                    : "none";
        });

        sortProducts();
    }

    function sortProducts() {
        if (!productGrid || !sortFilter) return;

        const cards = Array.from(productGrid.querySelectorAll(".product-card"));

        const sortValue = sortFilter.value;

        cards.sort((a, b) => {
            const priceA = Number(a.dataset.price || 0);
            const priceB = Number(b.dataset.price || 0);

            if (sortValue === "price-low") return priceA - priceB;
            if (sortValue === "price-high") return priceB - priceA;

            if (sortValue === "newest") {
                return (
                    Number(b.dataset.date || 0) - Number(a.dataset.date || 0)
                );
            }

            if (sortValue === "popular") {
                return (
                    Number(b.dataset.popularity || 0) -
                    Number(a.dataset.popularity || 0)
                );
            }

            return 0;
        });

        cards.forEach((card) => productGrid.appendChild(card));
    }

    [productSearch, categoryFilter, brandFilter, minPrice, maxPrice].forEach(
        (element) => {
            element?.addEventListener("input", filterProducts);
            element?.addEventListener("change", filterProducts);
        },
    );

    sortFilter?.addEventListener("change", sortProducts);

    // Read category from URL, for example:
    // /shop?category=skincare

    const urlParams = new URLSearchParams(window.location.search);
    const selectedCategory = urlParams.get("category");

    if (selectedCategory && categoryFilter) {
        categoryFilter.value = selectedCategory;
        filterProducts();
    }

    /* =========================================
       5. BRAND SEARCH
    ========================================= */

    const brandSearch = document.getElementById("brandSearch");

    if (brandSearch) {
        brandSearch.addEventListener("input", function () {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll(".brand-card").forEach((card) => {
                const text = card.textContent.toLowerCase();

                card.style.display = text.includes(keyword) ? "" : "none";
            });
        });
    }

    /* =========================================
       6. LOGIN & REGISTER TABS
    ========================================= */

    const authTabs = document.querySelectorAll(".auth-tab");
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");
    const authTitle = document.getElementById("authTitle");
    const authDescription = document.getElementById("authDescription");

    authTabs.forEach((tab) => {
        tab.addEventListener("click", function () {
            const mode = this.dataset.tab || this.dataset.mode;

            authTabs.forEach((item) => item.classList.remove("active"));
            this.classList.add("active");

            if (mode === "register") {
                if (loginForm) loginForm.hidden = true;
                if (registerForm) registerForm.hidden = false;

                if (authTitle) authTitle.textContent = "Create your account";
                if (authDescription) {
                    authDescription.textContent =
                        "Join DEWISH and discover your beauty favorites.";
                }
            } else {
                if (loginForm) loginForm.hidden = false;
                if (registerForm) registerForm.hidden = true;

                if (authTitle) authTitle.textContent = "Welcome back!";
                if (authDescription) {
                    authDescription.textContent =
                        "Sign in and pick up where your beauty journey left off.";
                }
            }
        });
    });

    /* =========================================
       7. SHOW / HIDE PASSWORD
    ========================================= */

    document.querySelectorAll(".password-toggle").forEach((button) => {
        button.addEventListener("click", function () {
            const input = this.parentElement.querySelector("input");

            if (!input) return;

            const showPassword = input.type === "password";

            input.type = showPassword ? "text" : "password";

            this.textContent = showPassword ? "Hide" : "Show";
        });
    });

    /* =========================================
   8. WISHLIST
========================================= */

    function updateWishlistButtons() {
        const wishlist = getWishlist();

        document.querySelectorAll(".wishlist-btn").forEach((button) => {
            const name = button.dataset.name;

            const exists = wishlist.some((item) => item.name === name);

            button.classList.toggle("active", exists);
            button.setAttribute("aria-pressed", String(exists));

            const icon = button.querySelector("span");

            if (icon) {
                icon.textContent = exists ? "♥" : "♡";
            } else {
                button.textContent = exists ? "♥" : "♡";
            }
        });
    }

    // Event delegation: satu listener untuk semua tombol wishlist
    document.addEventListener("click", function (event) {
        const button = event.target.closest(".wishlist-btn");

        if (!button) return;

        event.preventDefault();
        event.stopPropagation();

        const product = {
            product_id: Number(button.dataset.productId || 0),
            name: button.dataset.name,
            brand: button.dataset.brand || "",
            price: Number(button.dataset.price || 0),
            image: button.dataset.image || "",
        };

        if (!product.name) return;

        let wishlist = getWishlist();

        const index = wishlist.findIndex((item) => item.name === product.name);

        if (index >= 0) {
            wishlist.splice(index, 1);
        } else {
            wishlist.push(product);
        }

        saveWishlist(wishlist);
        updateWishlistButtons();

        if (typeof renderWishlist === "function") {
            renderWishlist();
        }
    });

    updateWishlistButtons();

    /* =========================================
   9. CART FUNCTIONS
========================================= */

    function updateCartCount() {
        const cart = getCart();

        const count = cart.reduce(
            (total, item) => total + Number(item.qty || item.quantity || 0),
            0,
        );

        document.querySelectorAll("#cartCount").forEach((element) => {
            element.textContent = count;
        });
    }

    async function addToCart(product, quantity = 1) {
        if (!product.name || !product.price || quantity < 1) return;

        if (!USER_ID) {
            openLoginModal(
                "Sign in first to add products to your shopping bag.",
            );
            return;
        }

        const productId = Number(product.product_id || product.id || 0);
        const variantId = product.variant_id
            ? Number(product.variant_id)
            : null;

        if (!productId) {
            alert("Product information is incomplete.");
            return;
        }

        try {
            await cartRequest(CART_API.store, "POST", {
                product_id: productId,
                product_variant_id: variantId,
                quantity: Number(quantity),
            });

            // Refresh cart from database if currently on cart page.
            await loadCartFromServer();

            updateCartCount();

            return true;
        } catch (error) {
            alert(error.message);
            return false;
        }
    }

    window.DEWISH_ADD_TO_CART = addToCart;

    /* =========================================
   10. WISHLIST PAGE
========================================= */

    function renderWishlist() {
        const container = document.getElementById("wishlistItems");

        if (!container) return;

        const wishlist = getWishlist();

        if (!wishlist.length) {
            container.innerHTML = `
            <div class="commerce-empty">
                <span class="empty-symbol">♡</span>
                <h2>Nothing here, just yet.</h2>
                <p>Save the products you love and keep them close.</p>
                <a href="/#shopProducts" class="commerce-button">
                    DISCOVER YOUR FAVORITES ↗
                </a>
            </div>
        `;
            return;
        }

        container.innerHTML = wishlist
            .map(
                (item) => `
        <article class="product-card wishlist-product"
            data-product-id="${escapeHTML(item.product_id || "")}">

            <div class="product-image">
                <img
                    src="${escapeHTML(item.image || "")}"
                    alt="${escapeHTML(item.name)}"
                >

                <button
                    type="button"
                    class="wishlist-btn active"
                    data-product-id="${escapeHTML(item.product_id || "")}"
                    data-name="${escapeHTML(item.name)}"
                    aria-label="Remove from wishlist"
                    aria-pressed="true"
                >♥</button>
            </div>

            <div class="product-info">
                <span class="product-brand">
                    ${escapeHTML(item.brand || "Beauty")}
                </span>

                <h3>${escapeHTML(item.name)}</h3>

                <div class="product-price">
                    <span>${rupiah(item.price)}</span>
                </div>

                <button
                    type="button"
                    class="remove-wishlist-item"
                    data-name="${escapeHTML(item.name)}"
                >
                    REMOVE FROM WISHLIST
                </button>
            </div>
        </article>
    `,
            )
            .join("");
    }

    renderWishlist();

    /* =========================================
   10. ADD TO CART BUTTON
========================================= */

    document.addEventListener("click", async function (event) {
        const button = event.target.closest(".add-to-cart");

        if (!button) return;

        if (button.dataset.loginRequired === "true") {
            event.preventDefault();

            openLoginModal(
                "Sign in first, beauty bestie! Log in to add this lovely find to your bag.",
            );

            return;
        }

        const product = {
            product_id: Number(
                button.dataset.productId || button.dataset.id || 0,
            ),
            variant_id: button.dataset.variantId
                ? Number(button.dataset.variantId)
                : null,
            name: button.dataset.name,
            brand: button.dataset.brand || "",
            price: Number(button.dataset.price || 0),
            image: button.dataset.image || "",
        };

        if (!product.product_id || !product.name || !product.price) {
            console.warn("Product data is incomplete:", product);
            alert("Product information is incomplete.");
            return;
        }

        const originalText = button.dataset.originalText || button.textContent;

        button.dataset.originalText = originalText;
        button.disabled = true;

        const success = await addToCart(product);

        if (success) {
            button.textContent = "Added ✓";
            button.classList.add("added");

            setTimeout(() => {
                button.textContent = originalText;
                button.classList.remove("added");
            }, 1200);
        }

        button.disabled = false;
    });

    /* =========================================
       11. CART API & RENDER SHOPPING CART
    ========================================= */

    const CART_API = {
        data: "/cart/data",
        store: "/cart/items",
        clear: "/cart",
    };

    function cartHeaders() {
        return {
            "Content-Type": "application/json",
            Accept: "application/json",
            "X-CSRF-TOKEN":
                document.querySelector('meta[name="csrf-token"]')?.content ||
                "",
        };
    }

    async function cartRequest(url, method = "GET", body = null) {
        const response = await fetch(url, {
            method,
            headers: cartHeaders(),
            ...(body ? { body: JSON.stringify(body) } : {}),
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(
                result.message ||
                    "Something went wrong with your shopping bag.",
            );
        }

        return result;
    }

    function mergeCartSelection(serverItems) {
        const oldCart = getCart();

        return serverItems.map((item) => {
            const previous = oldCart.find(
                (old) =>
                    Number(old.product_id || old.id) ===
                        Number(item.product_id) &&
                    Number(old.variant_id || 0) ===
                        Number(item.variant_id || 0),
            );

            return {
                ...item,
                selected: previous ? previous.selected !== false : true,
            };
        });
    }

    async function loadCartFromServer() {
        if (!USER_ID || !document.getElementById("cartItems")) return;

        try {
            const result = await cartRequest(CART_API.data);
            const cart = mergeCartSelection(result.items || []);

            saveCart(cart);
            renderCart();
        } catch (error) {
            console.error("Failed to load cart:", error);
        }
    }

    function renderCart() {
        const container = document.getElementById("cartItems");
        if (!container) return;

        const cart = getCart();
        const selected = cart.filter((item) => item.selected !== false);

        const totalQty = selected.reduce(
            (sum, item) => sum + Number(item.qty || 0),
            0,
        );

        const subtotal = selected.reduce(
            (sum, item) =>
                sum + Number(item.price || 0) * Number(item.qty || 0),
            0,
        );

        const countElement = document.getElementById("cartItemCount");
        const summaryCount = document.getElementById("summaryCount");
        const subtotalElement = document.getElementById("cartSubtotal");
        const totalElement = document.getElementById("cartTotal");
        const checkoutButton = document.getElementById("checkoutButton");

        if (countElement) {
            countElement.textContent = `(${cart.reduce(
                (sum, item) => sum + Number(item.qty || 0),
                0,
            )})`;
        }

        if (summaryCount) summaryCount.textContent = totalQty;
        if (subtotalElement) subtotalElement.textContent = rupiah(subtotal);
        if (totalElement) totalElement.textContent = rupiah(subtotal);

        if (checkoutButton) {
            const selectedItems = cart.filter(
                (item) => item.selected !== false,
            );

            const selectedIds = selectedItems
                .map((item) => Number(item.cart_item_id))
                .filter((id) => id > 0);

            const canCheckout =
                selectedItems.length > 0 &&
                selectedIds.length === selectedItems.length;

            checkoutButton.classList.toggle("disabled", !canCheckout);
            checkoutButton.setAttribute("aria-disabled", String(!canCheckout));

            checkoutButton.href = canCheckout
                ? `/checkout?items=${selectedIds.join(",")}`
                : "#";
        }

        if (!cart.length) {
            container.innerHTML = `
                <div class="cart-empty">
                    <span class="empty-icon">♡</span>
                    <h3>Your bag is feeling lonely.</h3>
                    <p>Looks like you haven't found your beauty favorites yet.</p>
                    <a href="/shop" class="cart-shop-btn">Explore products</a>
                </div>
            `;

            updateCartCount();
            return;
        }

        container.innerHTML = cart
            .map(
                (item, index) => `
            <article class="cart-item">
                <img
                    src="${escapeHTML(item.image || "")}"
                    alt="${escapeHTML(item.name)}"
                >

                <div class="cart-item-info">
                    <small>${escapeHTML(item.brand || "DEWISH BEAUTY")}</small>
                    <h3>${escapeHTML(item.name)}</h3>

                    <div class="cart-item-price">
                        ${rupiah(item.price)}
                    </div>

                    <div class="cart-item-controls">
                        <div class="quantity-control">
                            <button type="button"
                                data-cart-action="minus"
                                data-index="${index}">−</button>

                            <span>${item.qty}</span>

                            <button type="button"
                                data-cart-action="plus"
                                data-index="${index}">+</button>
                        </div>

                        <button type="button"
                            class="remove-item"
                            data-cart-action="remove"
                            data-index="${index}">
                            Remove
                        </button>
                    </div>
                </div>

                <div class="cart-item-end">
                    <input
                        class="cart-select"
                        type="checkbox"
                        data-cart-action="select"
                        data-index="${index}"
                        ${item.selected !== false ? "checked" : ""}
                        aria-label="Select ${escapeHTML(item.name)}"
                    >

                    <strong>${rupiah(item.price * item.qty)}</strong>
                </div>
            </article>
        `,
            )
            .join("");

        updateCartCount();
    }

    /* =========================================
       12. CART QUANTITY, REMOVE & SELECT
    ========================================= */

    document.addEventListener("click", async function (event) {
        const button = event.target.closest("[data-cart-action]");
        if (!button) return;

        const action = button.dataset.cartAction;
        if (action === "select") return;

        const index = Number(button.dataset.index);
        const cart = getCart();
        const item = cart[index];

        if (!item) return;

        if (!USER_ID) {
            openLoginModal("Sign in first to manage your shopping bag.");
            return;
        }

        try {
            if (action === "plus" || action === "minus") {
                const quantity =
                    Number(item.qty || 1) + (action === "plus" ? 1 : -1);

                if (quantity < 1) return;

                await cartRequest(`/cart/items/${item.cart_item_id}`, "PATCH", {
                    quantity,
                });
            }

            if (action === "remove") {
                await cartRequest(`/cart/items/${item.cart_item_id}`, "DELETE");
            }

            await loadCartFromServer();
        } catch (error) {
            alert(error.message);
        }
    });

    document.addEventListener("change", function (event) {
        const checkbox = event.target.closest('[data-cart-action="select"]');
        if (!checkbox) return;

        const index = Number(checkbox.dataset.index);
        const cart = getCart();

        if (!cart[index]) return;

        cart[index].selected = checkbox.checked;

        saveCart(cart);
        renderCart();
    });

    /* =========================================
       13. CLEAR CART
    ========================================= */

    document
        .getElementById("clearCart")
        ?.addEventListener("click", async function () {
            if (!getCart().length) return;

            if (!confirm("Are you sure you want to remove all products?")) {
                return;
            }

            if (!USER_ID) {
                openLoginModal("Sign in first to manage your shopping bag.");
                return;
            }

            try {
                await cartRequest(CART_API.clear, "DELETE");
                saveCart([]);
                renderCart();
            } catch (error) {
                alert(error.message);
            }
        });

    /* =========================================
       14. NEWSLETTER
    ========================================= */

    const newsletterForm = document.querySelector(".newsletter-form");

    if (newsletterForm) {
        newsletterForm.addEventListener("submit", function (event) {
            event.preventDefault();

            const emailInput = this.querySelector('input[type="email"]');

            if (!emailInput || !emailInput.value.trim()) return;

            alert("Thank you for joining the DEWISH beauty community!");

            this.reset();
        });
    }

    /* =========================================
       15. INITIALIZE
    ========================================= */

    updateCartCount();
    updateWishlistButtons();
    renderCart();
    loadCartFromServer();

    /* =========================================
   16. CHECKOUT
========================================= */

    const checkoutForm = document.getElementById("checkoutForm");

    if (checkoutForm) {
        checkoutForm.addEventListener("submit", function (event) {
            const address = checkoutForm.querySelector(
                'input[name="address_id"]:checked',
            );

            const cartItems = checkoutForm.querySelectorAll(
                'input[name="cart_item_ids[]"]',
            );

            const paymentGroups = [
                ...new Set(
                    [
                        ...checkoutForm.querySelectorAll(
                            'input[type="radio"][name^="payment_methods["]',
                        ),
                    ].map((input) => input.name),
                ),
            ];

            if (!address) {
                event.preventDefault();
                alert("Please select a shipping address first.");
                return;
            }

            if (!cartItems.length) {
                event.preventDefault();
                alert("Your shopping bag is empty.");
                return;
            }

            for (const group of paymentGroups) {
                if (
                    !checkoutForm.querySelector(
                        `input[name="${group}"]:checked`,
                    )
                ) {
                    event.preventDefault();
                    alert("Please select a payment method for every store.");
                    return;
                }
            }

            const submitButton = checkoutForm.querySelector(
                'button[type="submit"]',
            );

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = "Processing your order...";
            }
        });
    }

    /* =========================================
   COMPARE PRODUCTS
========================================= */

    const COMPARE_KEY = "dewish_compare";

    function getCompare() {
        try {
            return JSON.parse(localStorage.getItem(COMPARE_KEY)) || [];
        } catch {
            return [];
        }
    }

    function saveCompare(items) {
        localStorage.setItem(COMPARE_KEY, JSON.stringify(items));
    }

    function updateCompareButtons() {
        const compared = getCompare();

        document.querySelectorAll(".compare-btn").forEach((button) => {
            const exists = compared.some(
                (item) => item.name === button.dataset.name,
            );

            button.classList.toggle("active", exists);
            button.textContent = exists ? "Added to compare ✓" : "Compare";
        });
    }

    document.addEventListener("click", function (event) {
        const button = event.target.closest(".compare-btn");
        if (!button) return;

        const product = {
            name: button.dataset.name,
            brand: button.dataset.brand || "",
            price: Number(button.dataset.price || 0),
            image: button.dataset.image || "",
            category: button.dataset.category || "Beauty",
            size: button.dataset.size || "Not specified",
            ingredients: button.dataset.ingredients || "Not specified",
            benefits: button.dataset.benefits || "Not specified",
        };

        if (!product.name || !product.price) return;

        let compared = getCompare();
        const index = compared.findIndex((item) => item.name === product.name);

        if (index >= 0) {
            compared.splice(index, 1);
        } else {
            if (compared.length >= 3) {
                alert("You can compare up to 3 products.");
                return;
            }

            compared.push(product);
        }

        saveCompare(compared);
        updateCompareButtons();
    });

    function renderCompare() {
        const container = document.getElementById("compareContent");
        if (!container) return;

        const items = getCompare();

        if (!items.length) {
            container.innerHTML = `
            <div class="account-empty">
                <span>✳</span>
                <h2>No products to compare yet.</h2>
                <p>Add products from the shop to see them side by side.</p>
                <a href="/shop">Explore products →</a>
            </div>`;
            return;
        }

        const rows = [
            ["Brand", (item) => item.brand],
            ["Price", (item) => rupiah(item.price)],
            ["Category", (item) => item.category],
            ["Size", (item) => item.size],
            ["Key ingredients", (item) => item.ingredients],
            ["Benefits", (item) => item.benefits],
        ];

        container.innerHTML = `
        <table class="compare-table">
            <tbody>
                <tr>
                    <th>Product</th>
                    ${items
                        .map(
                            (item, index) => `
                        <td>
                            <img class="compare-product-image"
                                src="${escapeHTML(item.image)}" alt="">
                            <div class="compare-product-name">
                                ${escapeHTML(item.name)}
                            </div>
                            <button class="compare-remove"
                                data-compare-remove="${index}">
                                Remove
                            </button>
                            <button class="compare-add-cart"
                                data-compare-cart="${index}">
                                Add to Cart
                            </button>
                        </td>
                    `,
                        )
                        .join("")}
                </tr>
                ${rows
                    .map(
                        ([label, getter]) => `
                    <tr>
                        <th>${label}</th>
                        ${items
                            .map(
                                (item) => `
                            <td>${escapeHTML(getter(item))}</td>
                        `,
                            )
                            .join("")}
                    </tr>
                `,
                    )
                    .join("")}
            </tbody>
        </table>`;
    }

    document.addEventListener("click", function (event) {
        const remove = event.target.closest("[data-compare-remove]");
        if (remove) {
            const items = getCompare();
            items.splice(Number(remove.dataset.compareRemove), 1);
            saveCompare(items);
            renderCompare();
            updateCompareButtons();
        }

        const add = event.target.closest("[data-compare-cart]");
        if (add) {
            const item = getCompare()[Number(add.dataset.compareCart)];
            if (!item) return;

            addToCart({
                name: item.name,
                brand: item.brand,
                price: item.price,
                image: item.image,
            });

            alert("Product added to your shopping bag.");
        }
    });

    renderCompare();
    updateCompareButtons();

    /* =========================================
   MY ACCOUNT TABS
========================================= */

    const accountTabs = document.querySelectorAll(".account-tab");
    const accountPanels = document.querySelectorAll(".account-panel");

    accountTabs.forEach((tab) => {
        tab.addEventListener("click", function () {
            const target = this.dataset.panel;

            accountTabs.forEach((item) => item.classList.remove("active"));
            accountPanels.forEach((panel) => panel.classList.remove("active"));

            this.classList.add("active");

            document.getElementById("panel-" + target)?.classList.add("active");

            if (target === "wishlist") renderAccountWishlist();
            if (target === "shelf") renderBeautyShelf();
        });
    });

    /* =========================================
   MY ORDERS STATUS FILTER
========================================= */

    const orderFilterButtons = document.querySelectorAll(".order-filter");

    const orderCards = document.querySelectorAll(
        ".account-order-card[data-order-status]",
    );

    function filterAccountOrders(status) {
        orderCards.forEach((card) => {
            const cardStatus = (card.dataset.orderStatus || "").toLowerCase();

            const matches = status === "all" || cardStatus === status;

            card.style.display = matches ? "" : "none";
        });

        orderFilterButtons.forEach((button) => {
            const isActive = button.dataset.orderFilter === status;

            button.classList.toggle("active", isActive);
            button.setAttribute("aria-pressed", String(isActive));
        });
    }

    orderFilterButtons.forEach((button) => {
        button.addEventListener("click", function () {
            const status = (this.dataset.orderFilter || "all").toLowerCase();

            filterAccountOrders(status);
        });
    });

    // Default: tampilkan semua pesanan.
    if (orderFilterButtons.length) {
        filterAccountOrders("all");
    }

    /* =========================================
   ACCOUNT WISHLIST & BEAUTY SHELF
========================================= */

    function renderAccountProducts(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;

        const items = getWishlist();

        if (!items.length) {
            container.innerHTML = `
            <div class="account-empty">
                <span>♡</span>
                <h3>Your collection is waiting.</h3>
                <p>Save products from the shop to see them here.</p>
                <a href="/shop">Discover products →</a>
            </div>`;
            return;
        }

        container.innerHTML = items
            .map(
                (item, index) => `
        <article class="account-product">
            <img src="${escapeHTML(item.image)}" alt="">
            <strong>${escapeHTML(item.name)}</strong>
            <small>${escapeHTML(item.brand)} · ${rupiah(item.price)}</small>
            <button type="button" data-account-wishlist-remove="${index}">
                Remove from collection
            </button>
        </article>
    `,
            )
            .join("");
    }

    function renderAccountWishlist() {
        renderAccountProducts("accountWishlist");
    }

    function renderBeautyShelf() {
        renderAccountProducts("beautyShelf");
    }

    document.addEventListener("click", function (event) {
        const button = event.target.closest("[data-account-wishlist-remove]");
        if (!button) return;

        const items = getWishlist();
        items.splice(Number(button.dataset.accountWishlistRemove), 1);

        saveWishlist(items);
        updateWishlistButtons();
        renderAccountWishlist();
        renderBeautyShelf();
    });

    /* =========================================
   MY VOUCHERS
========================================= */

    document.querySelectorAll(".copy-voucher").forEach((button) => {
        button.addEventListener("click", async function () {
            const code = this.dataset.code;

            try {
                await navigator.clipboard.writeText(code);
                this.textContent = "Copied ✓";
            } catch {
                const input = document.createElement("textarea");
                input.value = code;
                document.body.appendChild(input);
                input.select();
                document.execCommand("copy");
                input.remove();
                this.textContent = "Copied ✓";
            }

            setTimeout(() => (this.textContent = "Copy code"), 1500);
        });
    });

    /* =========================================
   DEWISH MULTIPLE SHIPPING ADDRESSES
   DATABASE VERSION
========================================= */

    {
        const DEWISH_ADDRESS_KEY = `dewish_addresses_user_${USER_ID}`;
        const DEWISH_SELECTED_ADDRESS_KEY = `dewish_selected_address_user_${USER_ID}`;
        const ADDRESS_API = "/account/addresses";

        let savedAddresses = [];

        function getDewishAddresses() {
            return savedAddresses;
        }

        function saveDewishAddresses(addresses) {
            savedAddresses = addresses;
            localStorage.setItem(DEWISH_ADDRESS_KEY, JSON.stringify(addresses));
        }

        function formatDewishAddress(address) {
            return [
                address.detail,
                address.district,
                address.city,
                address.province,
                address.postal,
            ]
                .filter(Boolean)
                .join(", ");
        }

        function csrfToken() {
            return (
                document.querySelector('meta[name="csrf-token"]')?.content || ""
            );
        }

        async function addressRequest(url, method = "GET", data = null) {
            const options = {
                method,
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": csrfToken(),
                },
            };

            if (data) {
                options.headers["Content-Type"] = "application/json";
                options.body = JSON.stringify(data);
            }

            const response = await fetch(url, options);
            const result = await response.json();

            if (!response.ok) {
                if (response.status === 422 && result.errors) {
                    const firstError = Object.values(result.errors)[0]?.[0];
                    throw new Error(
                        firstError || "Please check your address data.",
                    );
                }

                throw new Error(result.message || "Failed to process address.");
            }

            return result;
        }

        function addressPayload(address) {
            return {
                label: address.label,
                recipient: address.recipient,
                phone: address.phone,
                province: address.province,
                city: address.city,
                district: address.district,
                postal: address.postal,
                detail: address.detail,
                notes: address.notes || null,
                is_default: Boolean(address.isDefault),
            };
        }

        async function syncAddressesFromDatabase() {
            try {
                const result = await addressRequest(ADDRESS_API);
                let databaseAddresses = result.addresses || [];

                saveDewishAddresses(databaseAddresses);

                const selectedId = localStorage.getItem(
                    DEWISH_SELECTED_ADDRESS_KEY,
                );

                if (
                    !databaseAddresses.some(
                        (address) => address.id === selectedId,
                    )
                ) {
                    const defaultAddress = databaseAddresses.find(
                        (address) => address.isDefault,
                    );

                    if (defaultAddress) {
                        localStorage.setItem(
                            DEWISH_SELECTED_ADDRESS_KEY,
                            defaultAddress.id,
                        );
                    } else {
                        localStorage.removeItem(DEWISH_SELECTED_ADDRESS_KEY);
                    }
                }

                renderSavedAddresses();
                renderCheckoutAddresses();
            } catch (error) {
                console.error("Address synchronization failed:", error);
                alert(error.message);
            }
        }

        function renderSavedAddresses() {
            const container = document.getElementById("savedAddresses");
            if (!container) return;

            const addresses = getDewishAddresses();

            if (!addresses.length) {
                container.innerHTML = `
                <div class="address-empty">
                    <span>♡</span>
                    <h3>No saved addresses yet</h3>
                    <p>Add your first delivery address.</p>
                </div>
            `;
                return;
            }

            container.innerHTML = addresses
                .map(
                    (address) => `
            <article class="saved-address-card">
                <div class="saved-address-top">
                    <strong>${escapeHTML(address.label)}</strong>
                    ${
                        address.isDefault
                            ? '<span class="default-address-badge">DEFAULT</span>'
                            : ""
                    }
                </div>

                <h3>${escapeHTML(address.recipient)}</h3>
                <p>${escapeHTML(address.phone)}</p>
                <p>${escapeHTML(formatDewishAddress(address))}</p>

                <div class="saved-address-actions">
                    <button type="button" data-edit-address="${address.id}">
                        Edit
                    </button>

                    <button type="button" data-delete-address="${address.id}">
                        Delete
                    </button>

                    ${
                        !address.isDefault
                            ? `<button type="button" data-default-address="${address.id}">
                                Set as default
                            </button>`
                            : ""
                    }
                </div>
            </article>
        `,
                )
                .join("");
        }

        function openDewishAddressForm(address = null) {
            const form = document.getElementById("addressForm");
            if (!form) return;

            form.hidden = false;

            document.getElementById("addressFormTitle").textContent = address
                ? "Edit Address"
                : "Add New Address";

            document.getElementById("addressId").value = address?.id || "";
            document.getElementById("addressLabel").value =
                address?.label || "";
            document.getElementById("addressRecipient").value =
                address?.recipient || "";
            document.getElementById("addressPhone").value =
                address?.phone || "";
            document.getElementById("addressProvince").value =
                address?.province || "";
            document.getElementById("addressCity").value = address?.city || "";
            document.getElementById("addressDistrict").value =
                address?.district || "";
            document.getElementById("addressPostal").value =
                address?.postal || "";
            document.getElementById("addressDetail").value =
                address?.detail || "";
            document.getElementById("addressDefault").checked = Boolean(
                address?.isDefault,
            );

            form.scrollIntoView({
                behavior: "smooth",
                block: "center",
            });
        }

        function closeDewishAddressForm() {
            const form = document.getElementById("addressForm");

            if (form) {
                form.reset();
                form.hidden = true;
            }
        }

        function renderCheckoutAddresses() {
            const container = document.getElementById("checkoutAddresses");
            if (!container) return;

            const selectedInput = document.getElementById(
                "selectedShippingAddress",
            );

            const addresses = getDewishAddresses();

            if (!addresses.length) {
                if (selectedInput) selectedInput.value = "";

                container.innerHTML = `
                <div class="address-empty">
                    <p>You don't have a saved address yet.</p>
                    <a href="/account">Add a shipping address first ↗</a>
                </div>
            `;
                return;
            }

            let selectedId = localStorage.getItem(DEWISH_SELECTED_ADDRESS_KEY);

            if (!addresses.some((address) => address.id === selectedId)) {
                const defaultAddress = addresses.find(
                    (address) => address.isDefault,
                );

                selectedId = (defaultAddress || addresses[0]).id;

                localStorage.setItem(DEWISH_SELECTED_ADDRESS_KEY, selectedId);
            }

            if (selectedInput) selectedInput.value = selectedId;

            container.innerHTML = addresses
                .map(
                    (address) => `
            <label class="checkout-address-card ${
                address.id === selectedId ? "selected" : ""
            }">
                <input
                    type="radio"
                    name="shipping_address"
                    value="${address.id}"
                    ${address.id === selectedId ? "checked" : ""}
                >

                <div class="checkout-address-info">
                    <div class="saved-address-top">
                        <strong>${escapeHTML(address.label)}</strong>

                        ${
                            address.isDefault
                                ? '<span class="default-address-badge">DEFAULT</span>'
                                : ""
                        }
                    </div>

                    <strong>${escapeHTML(address.recipient)}</strong>
                    <span>${escapeHTML(address.phone)}</span>
                    <span>${escapeHTML(formatDewishAddress(address))}</span>
                </div>
            </label>
        `,
                )
                .join("");
        }

        // Open add address form
        document
            .getElementById("addAddressBtn")
            ?.addEventListener("click", () => {
                openDewishAddressForm();
            });

        // Cancel address form
        document
            .getElementById("cancelAddressBtn")
            ?.addEventListener("click", () => {
                closeDewishAddressForm();
            });

        // Save / update address to database
        document
            .getElementById("addressForm")
            ?.addEventListener("submit", async function (event) {
                event.preventDefault();

                const id = document.getElementById("addressId").value;

                const address = {
                    id,
                    label: document.getElementById("addressLabel").value.trim(),
                    recipient: document
                        .getElementById("addressRecipient")
                        .value.trim(),
                    phone: document.getElementById("addressPhone").value.trim(),
                    province: document
                        .getElementById("addressProvince")
                        .value.trim(),
                    city: document.getElementById("addressCity").value.trim(),
                    district: document
                        .getElementById("addressDistrict")
                        .value.trim(),
                    postal: document
                        .getElementById("addressPostal")
                        .value.trim(),
                    detail: document
                        .getElementById("addressDetail")
                        .value.trim(),
                    isDefault:
                        document.getElementById("addressDefault").checked,
                };

                const existingIndex = savedAddresses.findIndex(
                    (item) => item.id === id,
                );

                if (
                    address.isDefault ||
                    (existingIndex === -1 && !savedAddresses.length)
                ) {
                    address.isDefault = true;
                }

                const payload = addressPayload(address);

                try {
                    const result = id
                        ? await addressRequest(
                              `${ADDRESS_API}/${id}`,
                              "PUT",
                              payload,
                          )
                        : await addressRequest(ADDRESS_API, "POST", payload);

                    const savedAddress = result.address;

                    let updated = [...savedAddresses];

                    if (address.isDefault) {
                        updated = updated.map((item) => ({
                            ...item,
                            isDefault: false,
                        }));
                    }

                    const index = updated.findIndex(
                        (item) => item.id === savedAddress.id,
                    );

                    if (index >= 0) {
                        updated[index] = savedAddress;
                    } else {
                        updated.push(savedAddress);
                    }

                    saveDewishAddresses(updated);

                    if (
                        savedAddress.isDefault ||
                        !localStorage.getItem(DEWISH_SELECTED_ADDRESS_KEY)
                    ) {
                        localStorage.setItem(
                            DEWISH_SELECTED_ADDRESS_KEY,
                            savedAddress.id,
                        );
                    }

                    closeDewishAddressForm();
                    renderSavedAddresses();
                    renderCheckoutAddresses();
                } catch (error) {
                    alert(error.message);
                }
            });

        // Edit, delete, and set default
        document
            .getElementById("savedAddresses")
            ?.addEventListener("click", async function (event) {
                const edit = event.target.closest("[data-edit-address]");
                const remove = event.target.closest("[data-delete-address]");
                const setDefault = event.target.closest(
                    "[data-default-address]",
                );

                if (edit) {
                    const address = savedAddresses.find(
                        (item) => item.id === edit.dataset.editAddress,
                    );

                    if (address) openDewishAddressForm(address);
                    return;
                }

                if (remove) {
                    const id = remove.dataset.deleteAddress;

                    if (!confirm("Delete this address?")) return;

                    try {
                        await addressRequest(`${ADDRESS_API}/${id}`, "DELETE");

                        const updated = savedAddresses.filter(
                            (item) => item.id !== id,
                        );

                        saveDewishAddresses(updated);

                        if (
                            localStorage.getItem(
                                DEWISH_SELECTED_ADDRESS_KEY,
                            ) === id
                        ) {
                            const next =
                                updated.find((item) => item.isDefault) ||
                                updated[0];

                            if (next) {
                                localStorage.setItem(
                                    DEWISH_SELECTED_ADDRESS_KEY,
                                    next.id,
                                );
                            } else {
                                localStorage.removeItem(
                                    DEWISH_SELECTED_ADDRESS_KEY,
                                );
                            }
                        }

                        renderSavedAddresses();
                        renderCheckoutAddresses();
                    } catch (error) {
                        alert(error.message);
                    }

                    return;
                }

                if (setDefault) {
                    const id = setDefault.dataset.defaultAddress;
                    const address = savedAddresses.find(
                        (item) => item.id === id,
                    );

                    if (!address) return;

                    try {
                        const result = await addressRequest(
                            `${ADDRESS_API}/${id}`,
                            "PUT",
                            {
                                ...addressPayload({
                                    ...address,
                                    isDefault: true,
                                }),
                            },
                        );

                        const updated = savedAddresses.map((item) => ({
                            ...item,
                            isDefault: item.id === id,
                        }));

                        saveDewishAddresses(updated);

                        localStorage.setItem(DEWISH_SELECTED_ADDRESS_KEY, id);

                        renderSavedAddresses();
                        renderCheckoutAddresses();
                    } catch (error) {
                        alert(error.message);
                    }
                }
            });

        // Choose address at checkout
        document
            .getElementById("checkoutAddresses")
            ?.addEventListener("change", function (event) {
                if (event.target.name !== "shipping_address") return;

                localStorage.setItem(
                    DEWISH_SELECTED_ADDRESS_KEY,
                    event.target.value,
                );

                const selectedInput = document.getElementById(
                    "selectedShippingAddress",
                );

                if (selectedInput) {
                    selectedInput.value = event.target.value;
                }

                renderCheckoutAddresses();
            });

        // Load addresses only when the user is authenticated
        if (
            USER_ID &&
            (document.getElementById("savedAddresses") ||
                document.getElementById("checkoutAddresses"))
        ) {
            syncAddressesFromDatabase();
        }
    }

    /* =========================================
   DEWISH ADMIN LOGIN — PLAYFUL INTERACTIONS
========================================= */

    document.addEventListener("DOMContentLoaded", function () {
        const loginPage = document.querySelector(".admin-login-page");

        if (!loginPage) return;

        const card = loginPage.querySelector(".admin-login-card");
        const groups = loginPage.querySelectorAll(".admin-login-group");

        // Input focus interaction
        groups.forEach((group) => {
            const input = group.querySelector("input");

            if (!input) return;

            input.addEventListener("focus", () => {
                group.classList.add("is-focused");
            });

            input.addEventListener("blur", () => {
                group.classList.remove("is-focused");
            });
        });

        // Subtle glass card movement on desktop
        if (card && window.matchMedia("(pointer: fine)").matches) {
            loginPage.addEventListener("mousemove", (event) => {
                const rect = card.getBoundingClientRect();

                const x = (event.clientX - rect.left) / rect.width - 0.5;
                const y = (event.clientY - rect.top) / rect.height - 0.5;

                card.style.transform = `perspective(1000px) rotateY(${x * 3}deg) rotateX(${-y * 3}deg)`;
            });

            loginPage.addEventListener("mouseleave", () => {
                card.style.transform = "";
            });
        }
    });

    /* DEWISH TRENDING BRAND SLIDER */
    document.addEventListener("DOMContentLoaded", function () {
        const slider = document.getElementById("trendingSlider");

        if (!slider) return;

        const slides = slider.querySelectorAll(".trending-slide");
        const next = document.getElementById("trendingNext");
        const prev = document.getElementById("trendingPrev");

        if (slides.length <= 1) return;

        let current = 0;
        let autoplay;

        function showSlide(index) {
            slides[current].classList.remove("active");

            current = (index + slides.length) % slides.length;

            slides[current].classList.add("active");
        }

        function startAutoplay() {
            clearInterval(autoplay);
            autoplay = setInterval(() => {
                showSlide(current + 1);
            }, 5000);
        }

        if (next) {
            next.addEventListener("click", function () {
                showSlide(current + 1);
                startAutoplay();
            });
        }

        if (prev) {
            prev.addEventListener("click", function () {
                showSlide(current - 1);
                startAutoplay();
            });
        }

        startAutoplay();
    });

    /* DEWISH — AUTOMATIC OFFICIAL STORE HERO SLIDER */
    document.addEventListener("DOMContentLoaded", function () {
        const slider = document.getElementById("heroSlider");

        if (!slider || slider.dataset.autoInitialized === "true") return;

        const slides = Array.from(slider.querySelectorAll(".hero-slide"));
        const dots = Array.from(slider.querySelectorAll(".hero-dot"));
        const prev = slider.querySelector("#heroPrev");
        const next = slider.querySelector("#heroNext");

        if (slides.length <= 1) return;

        slider.dataset.autoInitialized = "true";

        let currentIndex = Math.max(
            0,
            slides.findIndex((slide) => slide.classList.contains("active")),
        );

        let autoSlide;

        function showSlide(index) {
            currentIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, i) => {
                slide.classList.toggle("active", i === currentIndex);
            });

            dots.forEach((dot, i) => {
                dot.classList.toggle("active", i === currentIndex);
            });
        }

        function startAutoSlide() {
            clearInterval(autoSlide);

            autoSlide = setInterval(function () {
                showSlide(currentIndex + 1);
            }, 5000);
        }

        prev?.addEventListener("click", function () {
            showSlide(currentIndex - 1);
            startAutoSlide();
        });

        next?.addEventListener("click", function () {
            showSlide(currentIndex + 1);
            startAutoSlide();
        });

        dots.forEach((dot, index) => {
            dot.addEventListener("click", function () {
                showSlide(index);
                startAutoSlide();
            });
        });

        showSlide(currentIndex);
        startAutoSlide();
    });

    /* =========================================
   DEWISH PASSWORD VISIBILITY
========================================= */

    document.querySelectorAll("[data-password-toggle]").forEach((button) => {
        button.dataset.initialized = "true";

        button.addEventListener("click", () => {
            const inputId = button.dataset.passwordToggle;
            const passwordInput = document.getElementById(inputId);

            if (!passwordInput) return;

            const isPassword = passwordInput.type === "password";

            passwordInput.type = isPassword ? "text" : "password";

            button.setAttribute(
                "aria-label",
                isPassword ? "Hide password" : "Show password",
            );

            button.classList.toggle("is-visible", isPassword);
        });
    });

    /* =========================================
   SELLER APPLICATION FORM
========================================= */

    document.addEventListener("DOMContentLoaded", function () {
        const officialFields = document.getElementById("officialStoreFields");

        if (!officialFields) return;

        const storeTypeInputs = document.querySelectorAll(
            'input[name="store_type"]',
        );

        const officialRequiredFields = officialFields.querySelectorAll(
            "[data-official-required]",
        );

        function toggleOfficialFields() {
            const selectedType = document.querySelector(
                'input[name="store_type"]:checked',
            );

            const isOfficial =
                selectedType && selectedType.value === "official";

            officialFields.classList.toggle("is-visible", isOfficial);

            officialRequiredFields.forEach(function (field) {
                field.required = isOfficial;
                field.disabled = !isOfficial;
            });
        }

        storeTypeInputs.forEach(function (input) {
            input.addEventListener("change", toggleOfficialFields);
        });

        toggleOfficialFields();
    });

    /* =========================================
   DEWISH INGREDIENTS
========================================= */

    document.addEventListener("DOMContentLoaded", function () {
        // ADMIN IMAGE PREVIEW
        const ingredientImageInput = document.getElementById("image");
        const ingredientImagePreview = document.getElementById(
            "ingredientImagePreview",
        );
        const ingredientImagePlaceholder = document.getElementById(
            "ingredientImagePlaceholder",
        );

        if (ingredientImageInput && ingredientImagePreview) {
            ingredientImageInput.addEventListener("change", function () {
                const file = this.files && this.files[0];

                if (!file) return;

                if (!file.type.startsWith("image/")) {
                    alert("Please select a valid image.");
                    this.value = "";
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (event) {
                    ingredientImagePreview.src = event.target.result;
                    ingredientImagePreview.style.display = "block";

                    if (ingredientImagePlaceholder) {
                        ingredientImagePlaceholder.style.display = "none";
                    }
                };

                reader.readAsDataURL(file);
            });
        }

        // PUBLIC LIVE SEARCH
        const ingredientSearch = document.getElementById("ingredientSearch");
        const ingredientCards = document.querySelectorAll(
            "[data-ingredient-card]",
        );
        const ingredientNoResult =
            document.getElementById("ingredientNoResult");

        if (ingredientSearch) {
            ingredientSearch.addEventListener("input", function () {
                const keyword = this.value.toLowerCase().trim();
                let visibleCount = 0;

                ingredientCards.forEach(function (card) {
                    const name = card.dataset.name || "";
                    const benefits = (
                        card.dataset.benefits || ""
                    ).toLowerCase();

                    const matches =
                        name.includes(keyword) || benefits.includes(keyword);

                    card.hidden = !matches;

                    if (matches) visibleCount++;
                });

                if (ingredientNoResult) {
                    ingredientNoResult.hidden = visibleCount !== 0;
                }
            });
        }

        // PUBLIC INGREDIENT DETAIL POPUP
        const detailOverlay = document.getElementById("ingredientDetail");
        const detailClose = document.getElementById("ingredientDetailClose");
        const detailImage = document.getElementById("ingredientDetailImage");
        const detailName = document.getElementById("ingredientDetailName");
        const detailBenefits = document.getElementById(
            "ingredientDetailBenefits",
        );

        function closeIngredientDetail() {
            if (!detailOverlay) return;

            detailOverlay.classList.remove("active");
            detailOverlay.setAttribute("aria-hidden", "true");
            document.body.style.overflow = "";
        }

        document
            .querySelectorAll("[data-ingredient-detail]")
            .forEach(function (button) {
                button.addEventListener("click", function () {
                    if (!detailOverlay) return;

                    const card = button.closest("[data-ingredient-card]");
                    if (!card) return;

                    const image = card.querySelector(
                        ".ingredient-card-image img",
                    );
                    const name = card.querySelector("h3");

                    detailImage.src = image ? image.src : "";
                    detailImage.alt = name ? name.textContent : "Ingredient";
                    detailName.textContent = name ? name.textContent : "";
                    detailBenefits.textContent = card.dataset.benefits || "";

                    detailOverlay.classList.add("active");
                    detailOverlay.setAttribute("aria-hidden", "false");
                    document.body.style.overflow = "hidden";
                });
            });

        if (detailClose) {
            detailClose.addEventListener("click", closeIngredientDetail);
        }

        if (detailOverlay) {
            detailOverlay.addEventListener("click", function (event) {
                if (event.target === detailOverlay) {
                    closeIngredientDetail();
                }
            });
        }

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                closeIngredientDetail();
            }
        });
    });

    /* =========================================
   DEWISH SEARCH OVERLAY
========================================= */

    (function () {
        function initDewishSearch() {
            const toggle = document.getElementById("globalSearchToggle");
            const overlay = document.getElementById("globalSearchPanel");
            const closeButton = document.getElementById("closeGlobalSearch");
            const input = document.getElementById("globalSearchInput");

            if (!toggle || !overlay || !input) return;

            function openSearch() {
                overlay.classList.add("active");
                document.body.classList.add("search-open");
                toggle.setAttribute("aria-expanded", "true");

                setTimeout(function () {
                    input.focus();
                }, 100);
            }

            function closeSearch() {
                overlay.classList.remove("active");
                document.body.classList.remove("search-open");
                toggle.setAttribute("aria-expanded", "false");
            }

            toggle.addEventListener("click", openSearch);

            if (closeButton) {
                closeButton.addEventListener("click", closeSearch);
            }

            const backdrop = overlay.querySelector("[data-close-search]");

            if (backdrop) {
                backdrop.addEventListener("click", closeSearch);
            }

            document.addEventListener("keydown", function (event) {
                if (event.key === "Escape") {
                    closeSearch();
                }
            });

            overlay
                .querySelectorAll("[data-search-term]")
                .forEach(function (button) {
                    button.addEventListener("click", function () {
                        input.value = this.dataset.searchTerm;
                        input.form.submit();
                    });
                });
        }

        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", initDewishSearch);
        } else {
            initDewishSearch();
        }
    })();
});
