<?php
require_once 'config/config.php';
require_once 'includes/header.php';
?>

<style>
    
    .food-categories-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 0;
        justify-content: center;
        margin-bottom: 4rem;
        border-bottom: 2px solid #e5e7eb;
        background: white;
        padding: 0;
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
        padding: 0 2rem;
    }

    .food-category-link {
        display: inline-block;
        padding: 1rem 2rem;
        background: transparent;
        border: none;
        border-bottom: 3px solid transparent;
        text-decoration: none;
        color: var(--dark-gray);
        transition: all 0.3s ease;
        font-size: 1rem;
        font-weight: 500;
        text-align: center;
        cursor: pointer;
        position: relative;
    }

    .food-category-link:hover {
        color: var(--primary-blue);
        border-bottom-color: var(--primary-blue);
        background: rgba(255, 122, 61, 0.05);
    }

    .food-category-link.active {
        color: var(--accent-orange);
        border-bottom-color: var(--accent-orange);
        background: rgba(255, 122, 61, 0.1);
        font-weight: 600;
    }

    .food-items-section {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        display: none;
        max-width: 1200px;
        margin-left: auto;
        margin-right: auto;
        margin-bottom: 4rem;
        padding: 0 2rem 4rem;
    }

    .food-items-section.active {
        display: block;
    }

    .food-items-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .food-items-header i {
        font-size: 2rem;
        color: var(--primary-blue);
    }

    .food-items-header h2 {
        color: var(--primary-blue);
        font-size: 2rem;
        font-weight: 700;
    }

    .food-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .food-item {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 0;
        transition: all 0.3s ease;
        display: flex;
        align-items: stretch;
        overflow: hidden;
    }

    .food-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .food-item-content {
        flex: 1;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .food-item-image {
        width: 150px;
        height: 150px;
        background: #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 0.9rem;
        text-align: center;
        padding: 1rem;
        flex-shrink: 0;
    }

    .food-item-name {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--dark-gray);
        margin-bottom: 0.5rem;
    }

    .food-item-description {
        color: #64748b;
        margin-bottom: 1rem;
        line-height: 1.6;
    }

    .food-item-price {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--accent-orange);
        margin-top: auto;
    }

    .back-to-categories {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--primary-blue);
        color: white;
        padding: 0.8rem 1.5rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-bottom: 2rem;
    }

    .back-to-categories:hover {
        background: var(--accent-orange);
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .food-menu-hero h1 {
            font-size: 2rem;
        }

        .food-categories-nav {
            gap: 1rem;
        }

        .food-category-link {
            padding: 1rem 1.5rem;
            min-width: 100px;
        }

        .food-category-link i {
            font-size: 2rem;
        }

        .food-category-link span {
            font-size: 0.8rem;
        }

        .food-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
    }
</style>

<!-- Categories Navigation -->
<div class="food-categories-nav" id="categoriesNav">
    <a href="#" class="food-category-link active" onclick="showCategory('starters')">Starters</a>
    <a href="#" class="food-category-link" onclick="showCategory('main-course')">Main Course</a>
    <a href="#" class="food-category-link" onclick="showCategory('soups')">Soups</a>
    <a href="#" class="food-category-link" onclick="showCategory('breakfast')">All Day Breakfast</a>
    <a href="#" class="food-category-link" onclick="showCategory('hot-beverages')">Hot Beverages</a>
    <a href="#" class="food-category-link" onclick="showCategory('non-alcoholic')">Non-Alcoholic</a>
    <a href="#" class="food-category-link" onclick="showCategory('sides')">Sides</a>
    <a href="#" class="food-category-link" onclick="showCategory('vegetables')">Vegetables</a>
    <a href="#" class="food-category-link" onclick="showCategory('rice-meals')">Rice Meals</a>
    <a href="#" class="food-category-link" onclick="showCategory('dessert')">Dessert</a>
    <a href="#" class="food-category-link" onclick="showCategory('cocktails')">Cocktails</a>
</div>

<!-- Food Items Sections -->
    <div id="foodItemsContainer">
        <!-- Starters Section -->
        <div class="food-items-section" id="starters">
            <div class="food-items-header">
                <i class="fas fa-seedling"></i>
                <h2>Starters</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Crispy Pata</div>
                        <div class="food-item-description">Crispy fried pork knuckle with special dipping sauce</div>
                        <div class="food-item-price">₱350</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/crispy pata.jpg" alt="Crispy Pata" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Sizzling Sisig</div>
                        <div class="food-item-description">Sizzling chopped pork face with onions and chili</div>
                        <div class="food-item-price">₱280</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/sizzling sisig.jpg" alt="Sizzling Sisig" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Chicharon Bulaklak</div>
                        <div class="food-item-description">Crispy deep-fried pork intestines with vinegar dip</div>
                        <div class="food-item-price">₱220</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/chicharon bulaklak.jpg" alt="Chicharon Bulaklak" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Lumpia Shanghai</div>
                        <div class="food-item-description">Filipino-style spring rolls filled with ground pork</div>
                        <div class="food-item-price">₱180</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/lumpiang shanghai.avif" alt="Lumpia Shanghai" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Kinilaw</div>
                        <div class="food-item-description">Fresh raw fish marinated in vinegar and spices</div>
                        <div class="food-item-price">₱250</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/kinilaw.jpg" alt="Kinilaw" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Cheese Sticks</div>
                        <div class="food-item-description">Breaded mozzarella sticks with marinara sauce</div>
                        <div class="food-item-price">₱150</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/cheese sticks.jpg" alt="Cheese Sticks" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Course Section -->
        <div class="food-items-section" id="main-course">
            <div class="food-items-header">
                <i class="fas fa-drumstick-bite"></i>
                <h2>Main Course</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pork Sisig</div>
                        <div class="food-item-description">Sizzling chopped pork face with onions and chili</div>
                        <div class="food-item-price">₱280</div>
                    </div>
                    <div class="food-item-image">
                        <img src="images/sizzling sisig.jpg" alt="Pork Sisig" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pork Belly</div>
                        <div class="food-item-description">Grilled pork belly with special marinade</div>
                        <div class="food-item-price">₱320</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pork Chop</div>
                        <div class="food-item-description">Tender grilled pork chop with herbs and spices</div>
                        <div class="food-item-price">₱280</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pork BBQ</div>
                        <div class="food-item-description">Sweet and savory grilled pork barbecue</div>
                        <div class="food-item-price">₱250</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pork Liempo</div>
                        <div class="food-item-description">Grilled pork belly with Filipino-style marinade</div>
                        <div class="food-item-price">₱300</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pork Adobo</div>
                        <div class="food-item-description">Classic Filipino pork stew with soy sauce and vinegar</div>
                        <div class="food-item-price">₱260</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
            </div>
        </div>

        <!-- Soups Section -->
        <div class="food-items-section" id="soups">
            <div class="food-items-header">
                <i class="fas fa-bowl-food"></i>
                <h2>Soups</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Sinigang</div>
                        <div class="food-item-description">Traditional Filipino sour soup with pork and vegetables</div>
                        <div class="food-item-price">₱320</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Nilagang Baka</div>
                        <div class="food-item-description">Beef soup with vegetables in clear broth</div>
                        <div class="food-item-price">₱350</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Tinolang Manok</div>
                        <div class="food-item-description">Chicken soup with ginger and vegetables</div>
                        <div class="food-item-price">₱280</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
            </div>
        </div>

        <!-- All Day Breakfast Section -->
        <div class="food-items-section" id="breakfast">
            <div class="food-items-header">
                <i class="fas fa-egg"></i>
                <h2>All Day Breakfast</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Tapsilog</div>
                        <div class="food-item-description">Cured beef with fried rice and egg</div>
                        <div class="food-item-price">₱180</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Longsilog</div>
                        <div class="food-item-description">Filipino sausage with fried rice and egg</div>
                        <div class="food-item-price">₱160</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Spamsilog</div>
                        <div class="food-item-description">Spam with fried rice and egg</div>
                        <div class="food-item-price">₱150</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Bangsilog</div>
                        <div class="food-item-description">Fried milkfish with fried rice and egg</div>
                        <div class="food-item-price">₱170</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Hotsilog</div>
                        <div class="food-item-description">Hotdog with fried rice and egg</div>
                        <div class="food-item-price">₱140</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Cornsilog</div>
                        <div class="food-item-description">Corned beef with fried rice and egg</div>
                        <div class="food-item-price">₱160</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
            </div>
        </div>

        <!-- Hot Beverages Section -->
        <div class="food-items-section" id="hot-beverages">
            <div class="food-items-header">
                <i class="fas fa-coffee"></i>
                <h2>Hot Beverages</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Coffee</div>
                        <div class="food-item-description">Freshly brewed local coffee</div>
                        <div class="food-item-price">₱80</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Hot Chocolate</div>
                        <div class="food-item-description">Rich chocolate drink</div>
                        <div class="food-item-price">₱90</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Milo</div>
                        <div class="food-item-description">Chocolate malt drink</div>
                        <div class="food-item-price">₱85</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Tea</div>
                        <div class="food-item-description">Selection of premium teas</div>
                        <div class="food-item-price">₱70</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Coffee Latte</div>
                        <div class="food-item-description">Espresso with steamed milk</div>
                        <div class="food-item-price">₱120</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Cappuccino</div>
                        <div class="food-item-description">Espresso with frothed milk</div>
                        <div class="food-item-price">₱110</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
            </div>
        </div>

        <!-- Non-Alcoholic Section -->
        <div class="food-items-section" id="non-alcoholic">
            <div class="food-items-header">
                <i class="fas fa-glass-martini-alt"></i>
                <h2>Non-Alcoholic</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Coke</div>
                        <div class="food-item-description">Classic cola drink</div>
                        <div class="food-item-price">₱80</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Sprite</div>
                        <div class="food-item-description">Lemon-lime soda</div>
                        <div class="food-item-price">₱80</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Royal</div>
                        <div class="food-item-description">Orange-flavored soda</div>
                        <div class="food-item-price">₱80</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Mountain Dew</div>
                        <div class="food-item-description">Citrus-flavored soda</div>
                        <div class="food-item-price">₱80</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Iced Tea</div>
                        <div class="food-item-description">Sweet iced tea with lemon</div>
                        <div class="food-item-price">₱70</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Juice</div>
                        <div class="food-item-description">Fresh fruit juice</div>
                        <div class="food-item-price">₱90</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
            </div>
        </div>

        <!-- Sides Section -->
        <div class="food-items-section" id="sides">
            <div class="food-items-header">
                <i class="fas fa-french-fries"></i>
                <h2>Sides</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Rice</div>
                        <div class="food-item-description">Perfectly steamed white rice</div>
                        <div class="food-item-price">₱50</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Fries</div>
                        <div class="food-item-description">Crispy golden potato fries</div>
                        <div class="food-item-price">₱80</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Mashed Potato</div>
                        <div class="food-item-description">Creamy mashed potatoes with gravy</div>
                        <div class="food-item-price">₱90</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Vegetables</div>
                        <div class="food-item-description">Seasonal steamed vegetables</div>
                        <div class="food-item-price">₱90</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Coleslaw</div>
                        <div class="food-item-description">Creamy cabbage salad</div>
                        <div class="food-item-price">₱70</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Spaghetti</div>
                        <div class="food-item-description">Pasta with tomato sauce</div>
                        <div class="food-item-price">₱120</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
            </div>
        </div>

        <!-- Vegetables Section -->
        <div class="food-items-section" id="vegetables">
            <div class="food-items-header">
                <i class="fas fa-carrot"></i>
                <h2>Vegetables</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Chop Suey</div>
                        <div class="food-item-description">Mixed vegetables in savory sauce</div>
                        <div class="food-item-price">₱180</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Pinakbet</div>
                        <div class="food-item-description">Filipino vegetable stew with shrimp paste</div>
                        <div class="food-item-price">₱160</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Ginataan Gulay</div>
                        <div class="food-item-description">Vegetables in coconut milk</div>
                        <div class="food-item-price">₱170</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Dinengdeng</div>
                        <div class="food-item-description">Ilocano vegetable soup with fish</div>
                        <div class="food-item-price">₱150</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Laing</div>
                        <div class="food-item-description">Taro leaves in coconut milk</div>
                        <div class="food-item-price">₱140</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Kare-Kare</div>
                        <div class="food-item-description">Vegetable stew with peanut sauce</div>
                        <div class="food-item-price">₱200</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
            </div>
        </div>

        <!-- Rice Meals Section -->
        <div class="food-items-section" id="rice-meals">
            <div class="food-items-header">
                <i class="fas fa-bowl-rice"></i>
                <h2>Rice Meals</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Sinigang</div>
                        <div class="food-item-description">Milkfish in sour soup with rice</div>
                        <div class="food-item-price">₱320</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Fried Rice</div>
                        <div class="food-item-description">Mixed fried rice with meat and vegetables</div>
                        <div class="food-item-price">₱180</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Bistek</div>
                        <div class="food-item-description">Beef steak with rice and onions</div>
                        <div class="food-item-price">₱280</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Menudo</div>
                        <div class="food-item-description">Pork and liver stew with rice</div>
                        <div class="food-item-price">₱260</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Afritada</div>
                        <div class="food-item-description">Chicken and vegetable stew with rice</div>
                        <div class="food-item-price">₱250</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Mechado</div>
                        <div class="food-item-description">Beef and tomato stew with rice</div>
                        <div class="food-item-price">₱270</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
            </div>
        </div>

        <!-- Dessert Section -->
        <div class="food-items-section" id="dessert">
            <div class="food-items-header">
                <i class="fas fa-ice-cream"></i>
                <h2>Dessert</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Leche Flan</div>
                        <div class="food-item-description">Classic Filipino caramel custard</div>
                        <div class="food-item-price">₱90</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Halo-Halo</div>
                        <div class="food-item-description">Mixed Filipino dessert with ice cream</div>
                        <div class="food-item-price">₱120</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Ice Cream</div>
                        <div class="food-item-description">Vanilla ice cream with toppings</div>
                        <div class="food-item-price">₱100</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Cake</div>
                        <div class="food-item-description">Rich chocolate cake with frosting</div>
                        <div class="food-item-price">₱110</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Banana Split</div>
                        <div class="food-item-description">Ice cream with banana and toppings</div>
                        <div class="food-item-price">₱130</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Fruit Salad</div>
                        <div class="food-item-description">Mixed fruits in cream</div>
                        <div class="food-item-price">₱95</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
            </div>
        </div>

        <!-- Cocktails Section -->
        <div class="food-items-section" id="cocktails">
            <div class="food-items-header">
                <i class="fas fa-cocktail"></i>
                <h2>Cocktails</h2>
            </div>
            <div class="food-grid">
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Cuba Libre</div>
                        <div class="food-item-description">Rum, Coke, fresh calamansi. A twist on the classic—smooth, citrusy, and refreshing.</div>
                        <div class="food-item-price">₱149</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Beer Citruz Fizz</div>
                        <div class="food-item-description">Red Horse, Sprite, calamansi. A light, fizzy mix with the strength of beer and a citrus punch.</div>
                        <div class="food-item-price">₱159</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Golden Hour</div>
                        <div class="food-item-description">Tequila & pineapple. Tropical, sweet, and smooth—like sunset in a glass.</div>
                        <div class="food-item-price">₱149</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Island Mix</div>
                        <div class="food-item-description">Vodka, tequila, gin, rum, calamansi, Coke. A Long Island-style drink—strong, bold, and balanced.</div>
                        <div class="food-item-price">₱159</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Gin Citrus Cooler</div>
                        <div class="food-item-description">Gin, calamansi, soda. Light, crisp, and smooth with a Filipino twist.</div>
                        <div class="food-item-price">₱149</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Screw Driver</div>
                        <div class="food-item-description">Orange juice, water, gin, lime juice, and triple sec.</div>
                        <div class="food-item-price">₱399</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Red Alert</div>
                        <div class="food-item-description">Strawberry, pineapple, water, brandy.</div>
                        <div class="food-item-price">₱399</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Blue Lagoon</div>
                        <div class="food-item-description">Pineapple, water, gin, Sprite, blue curaçao.</div>
                        <div class="food-item-price">₱499</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
                <div class="food-item">
                    <div class="food-item-content">
                        <div class="food-item-name">Weng Weng</div>
                        <div class="food-item-description">Orange, pineapple, water, gin, brandy, tequila gold, grenadine.</div>
                        <div class="food-item-price">₱599</div>
                    </div>
                    <div class="food-item-image">
                        Image Placeholder
                    </div>
                </div>
            </div>
        </div>

<script>
    function showCategory(categoryId) {
        event.preventDefault();
        
        // Hide all sections
        const allSections = document.querySelectorAll('.food-items-section');
        allSections.forEach(section => {
            section.classList.remove('active');
        });
        
        // Show selected section
        const selectedSection = document.getElementById(categoryId);
        if (selectedSection) {
            selectedSection.classList.add('active');
        }
        
        // Update active category link
        const allLinks = document.querySelectorAll('.food-category-link');
        allLinks.forEach(link => {
            link.classList.remove('active');
        });
        
        event.currentTarget.classList.add('active');
    }

    // Show starters by default
    document.addEventListener('DOMContentLoaded', function() {
        const startersSection = document.getElementById('starters');
        if (startersSection) {
            startersSection.classList.add('active');
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>
