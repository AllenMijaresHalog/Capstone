
            document.addEventListener('DOMContentLoaded', function () {
                let cart = [];
                let defaultCartItems = 2;
                let currentNoteIndex = null; // For tracking which item is being noted

                // Add to Cart functionality
                document.querySelectorAll('.add-to-cart').forEach(button => {
                    button.addEventListener('click', function () {
                        const name = this.getAttribute('data-name');
                        const price = parseInt(this.getAttribute('data-price'));

                        addItemToCart(name, price);
                    });
                });

                // Add to Cart from Modal
                document.querySelector('.add-to-cart-modal').addEventListener('click', function () {
                    const name = document.getElementById('modalProductName').textContent;
                    const price = parseInt(document.getElementById('modalProductPrice').textContent.replace('₱', ''));

                    addItemToCart(name, price);
                });

                // Show More Details Modal
                document.querySelectorAll('.show-details').forEach(button => {
                    button.addEventListener('click', function () {
                        const name = this.getAttribute('data-name');
                        const description = this.getAttribute('data-description');
                        const price = this.getAttribute('data-price');

                        document.getElementById('modalProductName').textContent = name;
                        document.getElementById('modalProductDescription').textContent = description;
                        document.getElementById('modalProductPrice').textContent = price;

                        const productModal = new bootstrap.Modal(document.getElementById('productModal'));
                        productModal.show();
                    });
                });

                // Add item to cart function
                function addItemToCart(name, price) {
                    const existingItem = cart.find(item => item.name === name);
                    if (existingItem) {
                        existingItem.quantity++;
                        existingItem.total = existingItem.price * existingItem.quantity;
                    } else {
                        cart.push({
                            name: name,
                            price: price,
                            quantity: 1,
                            total: price,
                            note: '' // Initialize note
                        });
                    }

                    updateCartUI();
                }

                // Update Cart UI (for both Shopping Cart and Flower Shop Cart)
                function updateCartUI() {
                    const cartItemsContainer = document.getElementById('cartItems');
                    const shoppingCartItems = document.getElementById('shoppingCartItems');
                    cartItemsContainer.innerHTML = '';
                    shoppingCartItems.innerHTML = '';

                    let overallTotal = 0;
                    let cartCount = 0;

                    cart.forEach((item, index) => {
                        // Flower Shop Cart
                        cartItemsContainer.innerHTML += `
                            <tr>
                                <td class="d-flex align-items-center justify-content-start">
                                    <input type="checkbox" class="item-checkbox me-2" data-index="${index}">
                                    <img src="{{ asset('images/flower.jpeg') }}" alt="Flower" class="img-fluid" style="width: 50px; height: 50px;">
                                    <div class="ms-3">
                                        <strong>${item.name}</strong>
                                    </div>
                                </td>
                                <td class="price">₱${item.price}</td>
                                <td>
                                    <div class="quantity-control d-flex justify-content-center">
                                        <button class="btn btn-outline-secondary btn-sm decrease-btn" data-index="${index}">-</button>
                                        <input type="text" class="form-control text-center mx-2 quantity" value="${item.quantity}" readonly style="width: 50px;">
                                        <button class="btn btn-outline-secondary btn-sm increase-btn" data-index="${index}">+</button>
                                    </div>
                                </td>
                                <td class="total-price">₱${item.total}</td>
                                <td>
                                    <button class="btn btn-danger btn-sm remove-btn" data-index="${index}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;

                        // Shopping Cart (limited to 2 items)
                        if (cartCount < defaultCartItems) {
                            shoppingCartItems.innerHTML += `
                                <div class="cart-item">
                                    <div class="d-flex align-items-center">
                                        <input class="form-check-input me-2" type="checkbox">
                                        <label class="form-check-label"><strong>${item.name}</strong></label>
                                    </div>
                                    <div class="quantity-control">
                                        <input type="text" class="form-control text-center mx-2" value="${item.quantity}" readonly style="width: 50px;">
                                    </div>
                                </div>
                            `;
                            cartCount++;
                        }
                    });

                    // Attach checkbox event listeners for overall total
                    document.querySelectorAll('.item-checkbox').forEach(checkbox => {
                        checkbox.addEventListener('change', updateOverallTotal);
                    });

                    attachButtonListeners();
                    updateOverallTotal(); // Update overall total based on checked items
                }

                // Update overall total based on checked items
                function updateOverallTotal() {
                    let overallTotal = 0;
                    document.querySelectorAll('.item-checkbox').forEach(checkbox => {
                        if (checkbox.checked) {
                            const index = checkbox.getAttribute('data-index');
                            overallTotal += cart[index].total;
                        }
                    });

                    document.getElementById('overallTotal').value = `₱${overallTotal}`;
                }

                // Attach event listeners for dynamically created buttons
                function attachButtonListeners() {
                    document.querySelectorAll('.increase-btn').forEach(button => {
                        button.addEventListener('click', function () {
                            const index = this.getAttribute('data-index');
                            cart[index].quantity++;
                            cart[index].total = cart[index].price * cart[index].quantity;
                            updateCartUI();
                        });
                    });

                    document.querySelectorAll('.decrease-btn').forEach(button => {
                        button.addEventListener('click', function () {
                            const index = this.getAttribute('data-index');
                            if (cart[index].quantity > 1) {
                                cart[index].quantity--;
                                cart[index].total = cart[index].price * cart[index].quantity;
                                updateCartUI();
                            }
                        });
                    });

                    document.querySelectorAll('.remove-btn').forEach(button => {
                        button.addEventListener('click', function () {
                            const index = this.getAttribute('data-index');
                            cart.splice(index, 1);
                            updateCartUI();
                        });
                    });
                }

                // Handle Check Out button click to hide cart and show checkout flowers section
                document.getElementById('checkOutButton').addEventListener('click', function () {
                    if (cart.length > 0) {
                        updateCheckoutUI();
                    }

                    // Show the Checkout Section
                    document.getElementById('flowerCartSection').style.display = 'none';
                    document.getElementById('checkoutFlowersSection').style.display = 'block';
                });

                // Update Checkout UI
                function updateCheckoutUI() {
                    const checkoutFlowerItems = document.getElementById('checkoutFlowerItems');
                    checkoutFlowerItems.innerHTML = ''; // Clear previous items

                    let overallTotal = 0;

                    cart.forEach((item, index) => {
                        // Only include items whose checkbox is checked
                        const checkbox = document.querySelector(`.item-checkbox[data-index="${index}"]`);
                        if (checkbox && checkbox.checked) {
                            overallTotal += item.total;
                            checkoutFlowerItems.innerHTML += `
                                <div class="flower-details mb-3" style="border: 1px solid #ccc; padding: 10px; display: flex; justify-content: space-between; align-items: center;">
                                    <img src="{{ asset('images/flower.jpeg') }}" alt="Flower Image" class="img-fluid" style="width: 80px; height: 80px; border: 1px solid #ccc; margin-right: 10px;">
                                    <div class="details" style="flex-grow: 1;">
                                        <div>${item.name}</div>
                                        <div>₱${item.price} × ${item.quantity}</div>
                                        <div>
                                            <a href="#" class="text-muted add-note-link" data-index="${index}">Add a note to your order</a>
                                            ${item.note ? `<div class="note-text"><strong>Note:</strong> ${item.note}</div>` : ''}
                                        </div>
                                    </div>
                                </div>
                            `;
                        }
                    });

                    document.getElementById('checkoutSubtotal').textContent = `₱${overallTotal}`;
                    document.getElementById('checkoutTotalPayment').textContent = `₱${overallTotal + 50}`; // Including delivery fee
                }

                // Event delegation for Add Note links
                document.getElementById('checkoutFlowerItems').addEventListener('click', function (e) {
                    if (e.target && e.target.classList.contains('add-note-link')) {
                        e.preventDefault();
                        const index = e.target.getAttribute('data-index');
                        currentNoteIndex = index;
                        document.getElementById('noteInput').value = cart[index].note || '';
                        const addNoteModal = new bootstrap.Modal(document.getElementById('addNoteModal'));
                        addNoteModal.show();
                    }
                });

                // Handle Add Note button in the modal
                document.getElementById('addNoteButton').addEventListener('click', function () {
                    const note = document.getElementById('noteInput').value;
                    if (note !== null && currentNoteIndex !== null) {
                        // Save the note to the cart item
                        cart[currentNoteIndex].note = note;
                        // Update the checkout UI
                        updateCheckoutUI();
                    }
                    // Hide the modal
                    const addNoteModal = bootstrap.Modal.getInstance(document.getElementById('addNoteModal'));
                    addNoteModal.hide();
                    currentNoteIndex = null;
                });

                // Handle Cancel button in Check Out section to hide checkout and show cart section
                document.getElementById('cancelCheckoutButton').addEventListener('click', function () {
                    document.getElementById('checkoutFlowersSection').style.display = 'none';
                    document.getElementById('flowerCartSection').style.display = 'block';
                });

                // Toggle between cart and flower list
                const toggleCartButton = document.getElementById('toggleCartButton');
                const flowerListSection = document.getElementById('flowerListSection');
                const flowerCartSection = document.getElementById('flowerCartSection');
                const rightSectionTitle = document.getElementById('rightSectionTitle');

                toggleCartButton.addEventListener('click', function () {
                    const isCartVisible = flowerCartSection.style.display === 'block';

                    if (isCartVisible) {
                        flowerCartSection.style.display = 'none';
                        flowerListSection.style.display = 'block';
                        toggleCartButton.innerHTML = '<i class="fas fa-shopping-cart"></i> View Cart';
                        rightSectionTitle.innerText = 'List of Flowers';
                    } else {
                        flowerCartSection.style.display = 'block';
                        flowerListSection.style.display = 'none';
                        toggleCartButton.innerHTML = '<i class="fas fa-arrow-left"></i> View List of Flowers';
                        rightSectionTitle.innerText = 'Flower Shop Cart';
                    }
                });

                // Show default items
                showDefaultItems('flowerItems', 'showMoreFlowers', 12);
            });

            function showDefaultItems(containerId, showMoreButtonId, defaultItems) {
                const container = document.getElementById(containerId);
                const items = container.querySelectorAll('.col-md-4');
                const showMoreButton = document.getElementById(showMoreButtonId);

                for (let i = 0; i < items.length; i++) {
                    if (i >= defaultItems) {
                        items[i].classList.add('hidden');
                    } else {
                        items[i].classList.remove('hidden');
                    }
                }

                showMoreButton.addEventListener('click', function () {
                    const isShowingMore = showMoreButton.textContent === 'Show More';
                    if (isShowingMore) {
                        items.forEach(item => item.classList.remove('hidden'));
                        showMoreButton.textContent = 'Show Less';
                    } else {
                        for (let i = defaultItems; i < items.length; i++) {
                            items[i].classList.add('hidden');
                        }
                        showMoreButton.textContent = 'Show More';
                    }
                });
            }
       