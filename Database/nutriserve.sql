-- NutriServe Restaurant POS database
-- historical orders, or historical payments.
-- Import this file into the target database selected in phpMyAdmin.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- Table structure for table `rpos_admin`
--

DROP TABLE IF EXISTS `rpos_admin`;
CREATE TABLE IF NOT EXISTS `rpos_admin` (
  `admin_id` varchar(200) NOT NULL,
  `admin_name` varchar(200) NOT NULL,
  `admin_email` varchar(200) NOT NULL,
  `admin_password` varchar(200) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `rpos_admin`
--

INSERT INTO `rpos_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
('ADMIN001', 'System Admin', 'admin@nutriserve.gmail.com', 'f1601f6d45fa8c5cd37dd5c840dfd81a0f626243');

-- --------------------------------------------------------

--

-- --------------------------------------------------------

-- Table structure for table `rpos_customers`
--

DROP TABLE IF EXISTS `rpos_customers`;
CREATE TABLE IF NOT EXISTS `rpos_customers` (
  `customer_id` varchar(200) NOT NULL,
  `customer_name` varchar(200) NOT NULL,
  `customer_phoneno` varchar(200) NOT NULL,
  `customer_email` varchar(200) NOT NULL,
  `customer_password` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


-- --------------------------------------------------------

--

-- --------------------------------------------------------

-- Table structure for table `rpos_orders`
--

DROP TABLE IF EXISTS `rpos_orders`;
CREATE TABLE IF NOT EXISTS `rpos_orders` (
  `order_id` varchar(200) NOT NULL,
  `order_code` varchar(200) NOT NULL,
  `customer_id` varchar(200) NOT NULL,
  `customer_name` varchar(200) NOT NULL,
  `prod_id` varchar(200) NOT NULL,
  `prod_name` varchar(200) NOT NULL,
  `prod_price` varchar(200) NOT NULL,
  `prod_qty` varchar(200) NOT NULL,
  `order_status` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`order_id`),
  KEY `CustomerOrder` (`customer_id`),
  KEY `ProductOrder` (`prod_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


-- --------------------------------------------------------

--

-- --------------------------------------------------------

-- Table structure for table `rpos_payments`
--

DROP TABLE IF EXISTS `rpos_payments`;
CREATE TABLE IF NOT EXISTS `rpos_payments` (
  `pay_id` varchar(200) NOT NULL,
  `pay_code` varchar(200) NOT NULL,
  `order_code` varchar(200) NOT NULL,
  `customer_id` varchar(200) NOT NULL,
  `pay_amt` varchar(200) NOT NULL,
  `pay_method` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`pay_id`),
  KEY `order` (`order_code`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


-- --------------------------------------------------------

--

-- --------------------------------------------------------

-- Table structure for table `rpos_products`
--

DROP TABLE IF EXISTS `rpos_products`;
CREATE TABLE IF NOT EXISTS `rpos_products` (
  `prod_id` varchar(200) NOT NULL,
  `prod_code` varchar(200) NOT NULL,
  `prod_name` varchar(200) NOT NULL,
  `prod_img` varchar(200) NOT NULL,
  `prod_desc` longtext NOT NULL,
  `prod_price` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  `prod_category` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`prod_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `rpos_products`
--

INSERT INTO `rpos_products` (`prod_id`, `prod_code`, `prod_name`, `prod_img`, `prod_desc`, `prod_price`, `created_at`, `prod_category`) VALUES
('037b54d102', 'OCLI-5329', 'Strawberry Milkshake', 'strawberry_milkshake.jpg', 'A smooth and creamy milkshake blende with strawberries and milk for a refreshing fruity taste.', '129', '2026-12-26 14:02:24.948346', 'Beverages'),
('04dfcd9cf3', 'ETWL-3896', 'Green Grapes', 'green_grapes.jpg', 'Fresh green grapes served chilled for a crisp and naturally sweet snack.', '60', '2026-12-26 14:04:10.622007', 'Fruits'),
('05e791a731', 'KQRL-4537', 'Jowar roti', 'Jowar_roti.jpg', 'A wholesome Indian flatbread made from sorghum flour and served fresh.', '35', '2026-12-26 13:41:40.082050', 'Breads & Millets'),
('0c09675e9f', 'HMUR-8725', 'Garden Salad', 'garden_salad.jpg', 'A refreshing combination of fresh vegetables served with a light dressing.', '80', '2026-12-26 14:00:46.435583', 'Salads'),
('0c113aa564', 'JPRZ-7469', 'Jeera Rice', 'jeera_rice.jpg', 'Fragrant rice cooked with cumin seeds and mild spices for a simple and flavourful preparation.', '100', '2026-12-26 13:41:40.082050', 'Rice & Biriyani'),
('0d51153f3d', 'PYQM-0641', 'Chicken Biriyani', 'chicken_biryani.jpg', 'Fragnant basmati rice layered with tender chiccken and aromatic spices, served with raita.', '240', '2026-12-26 13:41:40.082050', 'Rice & Biriyani'),
('0fec886860', 'MVBS-6903', 'Rasmalai', 'rasmalai.jpg', 'Soft cottage cheese patties soaked in sweetened, flavoured milk and served chilled.', '70', '2026-12-26 14:07:34.743271', 'Desserts & Sweets'),
('100dbe8eb7', 'DXIF-3647', 'Curd Rice', 'curd_rice.jpg', 'A comforting rice preparation mixed with curd and finished with a traditional seasoning.', '70', '2026-12-26 13:41:40.082050', 'Rice & Biriyani'),
('14a4c5c2f5', 'XNVI-6178', 'Caesar', 'caesar_salad.jpg', 'A classic salad with crisp romaine lettuce, croutons, parmesan.', '110', '2026-12-26 14:00:46.435583', 'Salads'),
('171259f7aa', 'DOWL-5397', 'Chana Masala', 'chana_masala.jpg', 'Chickpeas simmered in a rich onion and tomato gravy with traditional Indian spices.', '130', '2026-12-26 13:45:41.405793', 'Curries & Gravies'),
('1bbfd00bf8', 'GXZH-2876', 'Apple Cubes with Honey', 'apple_cubes_honey.jpg', 'Fresh apple cubes lightly drizzled with honey for a naturally sweet and crunchy snack.', '80', '2026-12-26 14:04:10.622007', 'Fruits'),
('1dedb27a11', 'CNJL-0385', 'Egg Curry', 'egg_curry.jpg', 'Boiled eggs simmered in a flavourful onion and tomato gravy with aromatic spices.', '140', '2026-12-26 13:45:41.405793', 'Curries & Gravies'),
('1e0fa41eee', 'ICFU-1406', 'Submarine Sandwich', 'submarine_sandwich.jpg', 'A submarine sandwich, commonly known as a sub, hoagie, hero, Italian, grinder, wedge, or a spuckie, is a type of American cold or hot sandwich made from a cylindrical bread roll split lengthwise and filled with meats, cheeses, vegetables, and condiments. It has many different names.', '125', '2026-12-26 13:45:41.405793', 'Main Course'),
('20cbe83049', 'EDGQ-8347', 'Ragi Mudde Meal', 'ragi_mudde_meal.jpg', 'Traditional ragi mudde served with spicy sambar and vegetable palya.', '100', '2026-12-26 13:45:41.405793', 'Main Course'),
('2b8c6a7cfa', 'XRNU-1503', 'Ragi Mudde', 'ragi_mudde.jpg', 'Karnataka authentic ragi balls.', '50', '2026-12-26 13:41:40.082050', 'Breads & Millets'),
('2b976e49a0', 'CEWV-9438', 'Cheeseburger', 'Cheeseburger.jpg', 'A cheeseburger is a hamburger topped with cheese. Traditionally, the slice of cheese is placed on top of the meat patty. The cheese is usually added to the cooking hamburger patty shortly before serving, which allows the cheese to melt. Cheeseburgers can include variations in structure, ingredients and composition.', '200', '2026-12-26 13:45:41.405793', 'Main Course'),
('30bd96fa56', 'HTGJ-1620', 'Sambar', 'sambar.jpg', 'A traditional South Indian lentil-based curry prepared with vegetables, tamarind and aromatic spices.', '70', '2026-12-26 13:45:41.405793', 'Curries & Gravies'),
('38503b4bdc', 'LBZS-9836', 'Masala Dosa', 'masala_dosa.jpg', 'A crispy golden dosa filled with seasoned potato masala and served as a delicious breakfast meal.', '80', '2026-12-26 13:00:14.611576', 'Breakfast'),
('389c14c117', 'XMUI-7460', 'Vegetable Samosa', 'vegetable_samosa.jpg', 'Crispy samosa prepared with mashed potatoes, mixed vegetables and aromatic spices.', '60', '2026-12-26 13:55:58.674212', 'Snacks & Starters'),
('39399c25c2', 'NTFM-2670', 'Mango Kulfi', 'mango_kulfi.jpg', 'Traditional Indian frozen dessert prepared with milk and mango flavour.', '70', '2026-12-26 14:07:34.743271', 'Desserts & Sweets'),
('3a3eecc14b', 'DWUH-4091', 'Butter Naan', 'Butter_naan.jpg', 'Soft and fluffy naan baked until golden, finished with a light coating of butter.', '40', '2026-12-26 13:41:40.082050', 'Breads & Millets'),
('3d3f73a4ae', 'OZCH-9416', 'Sprouts Salad', 'sprouts_salad.jpg', 'A healthy mix of fresh sprouts, vegetables and light seasonings.', '90', '2026-12-26 14:00:46.435583', 'Salads'),
('3e9805059a', 'CTNO-6174', 'Watermelon Juice', 'watermelon_juice.jpg', 'A refreshing summer drink made from fresh watermelon, offering natural sweetness and hydration.', '69', '2026-12-26 14:02:24.948346', 'Beverages'),
('42a51de3d5', 'OJLF-6134', 'Chocolate Brownie', 'chocolate_brownie.jpg', 'A rich and soft chocolate dessert with a moist texture and deep cocoa flavour.', '100', '2026-12-26 14:07:34.743271', 'Desserts & Sweets'),
('48525d5bd5', 'ZNCV-0354', 'Caramel Custard', 'caramel_custard.jpg', 'A smooth and creamy custard dessert topped with a layer of sweet caramel sauce.', '80', '2026-12-26 14:07:34.743271', 'Desserts & Sweets'),
('4d4b3004a4', 'ZEFC-6142', 'Spinach Soup', 'spinach_soup.jpg', 'A nutritious and smooth soup prepared with fresh spinach and mild seasonings.', '80', '2026-12-26 13:58:32.839430', 'Soups'),
('4ece4841c0', 'RBQD-5987', 'Tomato Slices', 'tomato_slices.png', 'Freshly sliced tomato added with salt and pepper.', '25', '2026-12-26 14:06:12.264089', 'Vegetables'),
('4f1108371e', 'FYZQ-9148', 'Gobi Manchurian', 'gobi_manchurian.jpg', 'Crispy cauliflower florets tossed in a flavourful Indo-Chinese sauce with garlic and seasonings.', '120', '2026-12-26 13:55:58.674212', 'Snacks & Starters'),
('578535d6b2', 'VNEX-4932', 'Plain Dosa', 'plain_dosa.jpg', 'A thin and crispy South Indian pancake prepared from fermented rice and urad dal batter.', '60', '2026-12-26 13:04:24.484915', 'Breakfast'),
('5a39fd2475', 'CBSD-4258', 'Mushroom Biriyani', 'mushroom_biryani.jpg', 'Fragrant basmati rice cooked with juicy mushrooms and aromatic spices.', '125', '2026-12-26 13:41:40.082050', 'Rice & Biriyani'),
('5c0ff3b3b0', 'XRJE-9038', 'Palak Paneer', 'palak_paneer.jpg', 'Soft paneer cubes cooked in a creamy spinach gravy tempered with garlic, cumin, and mild spices', '219', '2026-12-26 13:45:41.405793', 'Main Course'),
('638f17e257', 'EJIG-0865', 'Carrot Halwa', 'carrot_halwa.jpg', 'A traditional Indian sweet prepared with grated carrots, milk, sugar and nuts.', '80', '2026-12-26 14:07:34.743271', 'Desserts & Sweets'),
('6b1f802269', 'DWOC-0471', 'Lemon Rice', 'lemon_rice.jpg', 'A traditional South Indian rice dish flavoured with lemon juice, turmeric, peanuts and spices.', '80', '2026-12-26 13:41:40.082050', 'Rice & Biriyani'),
('6c034b1a02', 'OZJS-4785', 'Paneer Biriyani', 'paneer_biryani.jpg', 'Fragrant basmati rice layered with soft paneer cubes.', '199', '2026-12-26 13:41:40.082050', 'Rice & Biriyani'),
('6c3d299547', 'RUOK-1425', 'Chapathi', 'chapathi.jpg', 'Soft and thin Indian flatbread prepared with whole wheat flour and cooked on a hot griddle.', '15', '2026-12-26 13:41:40.082050', 'Breads & Millets'),
('6f032503b0', 'QTND-7506', 'Orange Juice', 'orange_juice.jpg', 'Freshly prepared orange juice with a naturally sweet and tangy citrus flavour.', '79', '2026-12-26 14:02:24.948346', 'Beverages'),
('6ff1213601', 'OESR-6923', 'Vegetable Spring Rolls', 'vegetable_spring_rolls.jpg', 'Crispy rolls filled with seasoned mixed vegetables and wrapped in a thin pastry sheet.', '100', '2026-12-26 13:55:58.674212', 'Snacks & Starters'),
('70125e0a35', 'ZXLN-6928', 'Kadai Mushroom', 'kadai_mushroom.jpg', 'Fresh mushrooms cooked with capsicum, onions and tomatoes in a spicy kadai masala.', '160', '2026-12-26 13:45:41.405793', 'Curries & Gravies'),
('743eab663b', 'TZRV-8752', 'Fruit Salad', 'fruit_salad.jpg', 'A refreshing combination of freshly cut seasonal fruits served together.', '90', '2026-12-26 14:00:46.435583', 'Salads'),
('749ead3eb0', 'PBDC-8064', 'Lemon Mint Juice', 'lemon_mint_juice.jpg', 'A refreshing drink prepared with freshly squeezed lime juice, water and a balanced touch of sweetness.', '49', '2026-12-26 14:02:24.948346', 'Beverages'),
('75112788fa', 'BMWR-8651', 'Sautéed Broccoli with Peppers', 'sauteed_broccoli_peppers.png', 'Tender broccoli florets sautéed with colourful bell peppers and light seasoning.', '65', '2026-12-26 14:06:12.264089', 'Vegetables'),
('767d9a4fc8', 'TIJH-3759', 'Rava Idli', 'rava_idli.jpg', 'Soft and spongy rava idlis steamed and served hot with coconut chutney and sambar.', '65', '2026-12-26 13:41:40.082050', 'Breakfast'),
('771c94668e', 'UOYW-8470', 'French Fries', 'french_fries.jpg', 'Golden and crispy potato strips, lightly seasoned and served as a popular snack.', '90', '2026-12-26 13:55:58.674212', 'Snacks & Starters'),
('77662080c7', 'VLKJ-1375', 'South Indian Veg Meals', 'south_indian_veg_meals.jpg', 'A complete Indian meal served with rice, curry, dal, papad and pickle for a wholesome meal', '160', '2026-12-26 14:12:55.344636', 'Main Course'),
('79b0edb6fe', 'BMOT-1502', 'Lentil Soup', 'lentil_soup.jpg', 'A light and refreshing broth prepared with fresh vegetables and mild seasonings.', '70', '2026-12-26 13:58:32.839430', 'Soups'),
('7deac1dc84', 'TFAV-7485', 'Poha', 'poha.jpg', 'Light and fluffy poha tossed with roasted peanuts, curry leaves.', '60', '2026-12-26 13:17:20.159858', 'Breakfast'),
('7f009a7665', 'GWFX-8697', 'Grilled Chicken', 'grilled_chicken.jpg', 'Juicy chicken breast marinated in herbs and spices, grilled to perfection and served hot.', '249', '2026-12-26 13:45:41.405793', 'Main Course'),
('826e6f687f', 'AYFW-2683', 'Margherita Pizza', 'Margherita_Pizza.jpg', 'Pizza margherita, as the Italians call it, is a simple pizza hailing from Naples. When done right, margherita pizza features a bubbly crust, crushed San Marzano tomato sauce, fresh mozzarella and basil, a drizzle of olive oil, and a sprinkle of salt.', '129', '2026-12-26 13:45:41.405793', 'Main Course'),
('83f21f0550', 'INMQ-3068', 'Mushroom Soup', 'mushroom_soup.jpg', 'A creamy and comforting soup made with mushrooms, milk and gentle seasoning.', '100', '2026-12-26 13:58:32.839430', 'Soups'),
('8472dc8f27', 'XFWY-4572', 'Hara Bhara Kebab', 'hara_bhara_kebab.jpg', 'Delicious green patties prepared with spinach, peas, potatoes and mild spices.', '100', '2026-12-26 13:55:58.674212', 'Snacks & Starters'),
('8628b48020', 'SWHC-1752', 'Dal Tadka', 'dal_tadka.jpg', 'Yellow lentils cooked until soft and finished with a flavourful tempering of spices and herbs.', '120', '2026-12-26 13:45:41.405793', 'Curries & Gravies'),
('86c56d0d9a', 'DOFH-5486', 'Aloo Gobi', 'aloo_gobi.jpg', 'Potatoes and cauliflower cooked together with turmeric, spices and fresh herbs.', '120', '2026-12-26 13:45:41.405793', 'Curries & Gravies'),
('89b2eaa777', 'JORZ-0578', 'Paneer Butter Masala', 'paneer_butter_masala.jpg', 'Soft paneer cubes cooked in a rich and creamy tomato-based gravy with Indian spices.', '250', '2026-12-26 13:45:41.405793', 'Main Course'),
('91c4534739', 'PGOS-2813', 'Papaya cubes', 'papaya_cubes.jpg', 'Fresh papaya cubes with a soft texture and naturally sweet flavour.', '50', '2026-12-26 14:04:10.622007', 'Fruits'),
('933fd6ab61', 'GWQP-5702', 'Pomegranate Juice', 'pomegranate_juice.jpg', 'Freshly prepared pomegranate juice', '89', '2026-12-26 14:02:24.948346', 'Beverages'),
('956e04517f', 'FNOE-2168', 'Pulkha', 'Phulka.jpg', 'Light and soft whole-wheat flatbread, cooked until it puffs naturally.', '15', '2026-12-26 13:41:40.082050', 'Breads & Millets'),
('97972e8d63', 'CVWJ-6492', 'Irish Coffee', 'irishcoffee.jpg', 'Irish coffee is a caffeinated alcoholic drink consisting of Irish whiskey, hot coffee, and sugar, stirred, and topped with cream The coffee is drunk through the cream', '110', '2026-02-21 16:32:37.573995', 'Coffee'),
('9804fc6154', 'UXLP-8201', 'Pomegranate seeds', 'pomegranate_seeds.jpg', 'Fresh pomegranate seeds served as a colourful and juicy fruit portion.', '90', '2026-12-26 14:04:10.622007', 'Fruits'),
('98e70d1f94', 'KMXT-3457', 'Rasam', 'rasam.jpg', 'A light and tangy South Indian preparation made with tamarind, tomatoes, pepper and spices.', '60', '2026-12-26 13:45:41.405793', 'Curries & Gravies'),
('9ddb4e1bc5', 'GZNA-0618', 'Cold Coffee', 'cold_coffee.jpg', 'A chilled and creamy coffee beverage blended with milk and coffee for a refreshing taste.', '99', '2026-12-26 14:02:24.948346', 'Beverages'),
('a00bd9e6a9', 'EZHY-9372', 'Plain Naan', 'Plain_naan.jpg', 'Traditional leavened Indian flatbread, oven-baked with a soft centre and lightly charred surface.', '30', '2026-12-26 13:41:40.082050', 'Breads & Millets'),
('a3c0b7eadc', 'AEHV-3206', 'Bhindi Masala', 'bhindi_masala.jpg', 'Tender okra cooked with onions, tomatoes and traditional Indian spices.', '130', '2026-12-26 13:45:41.405793', 'Curries & Gravies'),
('aa251cbba6', 'SMLN-5280', 'Mushroom Masala', 'mushroom_masala.jpg', 'Fresh mushrooms simmered in a rich, spiced onion-tomato gravy with cream and kasuri methi, served hot.', '199', '2026-12-26 13:45:41.405793', 'Main Course'),
('aead339a9f', 'HBXK-1697', 'Cucumber Tomato Salad', 'cucumber_tomato_salad.jpg', 'Fresh cucumber and tomato slices tossed with mild seasoning for a crisp and refreshing side dish.', '40', '2026-12-26 14:00:46.435583', 'Salads'),
('af0f31bddb', 'TJDH-2573', 'Onion pakoda', 'onion_pakoda.jpg', 'Crispy fritters prepared with sliced onions, gram flour and traditional Indian spices.', '60', '2026-12-26 13:55:58.674212', 'Snacks & Starters'),
('b0aae0ba5b', 'IACQ-8703', 'Roasted Sweet Potato', 'roasted_sweet_potato.png', 'Sweet potato pieces roasted until tender with a lightly seasoned outer surface.', '50', '2026-12-26 14:06:12.264089', 'Vegetables'),
('b1442ce965', 'EHKA-2394', 'Chickpea Salad', 'chickpea_salad.jpg', 'A wholesome salad made with boiled chickpeas, fresh vegetables and a light dressing.', '60', '2026-12-26 14:00:46.435583', 'Salads'),
('b924ca9d76', 'XNUP-3054', 'Vanilla Ice Cream', 'vanilla_ice_cream.jpg', 'Smooth and creamy vanilla-flavoured ice cream served chilled.', '60', '2026-12-26 14:07:34.743271', 'Desserts & Sweets'),
('ba07f384c5', 'QKBP-1036', 'Pineapple cubes', 'pineapple_cubes.jpg', 'Fresh pineapple pieces offering a juicy, sweet and tangy taste.', '60', '2026-12-26 14:04:10.622007', 'Fruits'),
('bb02d348d9', 'AMLH-7943', 'Vegetable Upma', 'vegetable_upma.jpg', 'A breakfast dish prepared with roasted semolina, vegetables and mild spices.', '50', '2026-12-26 13:41:40.082050', 'Breakfast'),
('bd200ef837', 'HEIY-6034', 'Turkish Coffee', 'turkshcoffee.jpg', 'Turkish coffee is a style of coffee prepared in a cezve using very finely ground coffee beans without filtering.', '89', '2026-02-21 16:32:37.541891', 'Coffee'),
('bf76bf3ea8', 'UMAV-2507', 'Ragi Roti', 'Ragi_roti.jpg', 'A traditional flatbread prepared with nutritious finger millet flour and mild seasonings.', '35', '2026-12-26 13:41:40.082050', 'Breads & Millets'),
('c5b3b7522a', 'SZIM-7620', 'Vegetable Biriyani', 'vegetable_biryani.jpg', 'Aromatic rice cooked with mixed vegetables and mild spices for a wholesome meal.', '120', '2026-12-26 13:41:40.082050', 'Rice & Biriyani'),
('c7a2549474', 'KCUJ-7368', 'Banana Slices', 'banana_slices.jpg', 'Freshly sliced ripe bananas served as a simple and naturally sweet fruit option.', '40', '2026-12-26 14:04:10.622007', 'Fruits'),
('cabace8419', 'DAWQ-1360', 'Banana Smoothie', 'banana_smoothie.jpg', 'A creamy and refreshing smoothie made with ripe bananas and milk, blended to a smooth.', '99', '2026-12-26 14:02:24.948346', 'Beverages'),
('caeddfd0b6', 'GUNX-2749', 'Chicken Clear Soup', 'chicken_clear_soup.jpg', 'A warm and light broth prepared with chicken, herbs and mild spices.', '110', '2026-12-26 13:58:32.839430', 'Soups'),
('cd1dc44a94', 'AZVU-4512', 'Sweet Corn Soup', 'sweet_corn_soup.jpg', 'A light and creamy soup made with sweet corn and vegetables for a naturally sweet flavour.', '80', '2026-12-26 13:58:32.839430', 'Soups'),
('ce01c8992e', 'VKES-0642', 'Hot and Sour Soup', 'hot_sour_vegetable_soup.jpg', 'A flavourful soup prepared with vegetables, spices and a balanced combination of hot and sour flavours.', '90', '2026-12-26 13:58:32.839430', 'Soups'),
('ce70630bef', 'WSHL-0187', 'Carrot Slices', 'carrot_slices.png', 'Freshly sliced carrot.', '40', '2026-12-26 14:06:12.264089', 'Vegetables'),
('d0969dda8d', 'HNJQ-4568', 'Paneer Tikka', 'paneer_tikka.jpg', 'Marinated paneer cubes grilled with spices and vegetables for a smoky and flavourful starter.', '160', '2026-12-26 13:55:58.674212', 'Snacks & Starters'),
('d5339c3502', 'OXCL-6709', 'Chocolate Lava Cake', 'chocolate_lava_cake.jpg', 'A warm chocolate cake with a soft outer layer and a rich molten chocolate centre.', '120', '2026-12-26 14:07:34.743271', 'Desserts & Sweets'),
('d5725ae2c3', 'MTIB-5240', 'Mango Smoothie', 'mango_smoothie.jpg', 'A delicious and refreshing drink prepared with ripe mangoes and milk, offering a naturally sweet.', '119', '2026-12-26 14:02:24.948346', 'Beverages'),
('d789ea7ffe', 'RSTY-6870', 'Oats Porridge', 'oats_porridge.jpg', 'Creamy and wholesome oats porridge slow-cooked in milk.', '70', '2026-12-26 13:11:41.732434', 'Breakfast'),
('da30599650', 'CDUF-9514', 'Pongal', 'pongal.jpg', 'A comforting South Indian dish made with rice, moong dal, pepper and mild seasonings.', '60', '2026-12-26 13:20:39.781592', 'Breakfast'),
('da9dcfa3d3', 'TJSB-3971', 'Sautéed Mushrooms and Zucchini', 'sauteed_mushrooms_zucchini.png', 'Fresh mushrooms and zucchini cooked together with mild seasoning for a wholesome vegetable dish.', '70', '2026-12-26 14:06:12.264089', 'Vegetables'),
('dbd58747a1', 'OITS-0726', 'Tandoori roti', 'Tandoori_roti.jpg', 'Whole-wheat flatbread traditionally baked in a tandoor for an authentic smoky flavour.', '30', '2026-12-26 13:41:40.082050', 'Breads & Millets'),
('dbf6a32f75', 'ABTM-6450', 'Greek Salad', 'greek_salad.jpg', 'A colourful salad prepared with cucumber, tomatoes, onions, olives and cheese.', '130', '2026-12-26 14:00:46.435583', 'Salads'),
('e01dcbe620', 'JIYL-5692', 'Sautéed Green Beans', 'sauteed_green_beans.png', 'Fresh green beans lightly sautéed with seasoning to retain their natural flavour and texture.', '50', '2026-12-26 14:06:12.264089', 'Vegetables'),
('e02fa15991', 'LDOE-4587', 'Idli', 'idli.jpg', 'Soft and fluffy steamed rice cakes prepared from fermented rice and urad dal batter.', '40', '2026-12-26 12:51:46.999826', 'Breakfast'),
('e2af35d095', 'IDLC-7819', 'Pepperoni Pizza', 'Pepperoni_Pizza.jpg', 'Pepperoni is an American variety of spicy salami made from cured pork and beef seasoned with paprika or other chili pepper. Prior to cooking, pepperoni is characteristically soft, slightly smoky, and bright red. Thinly sliced pepperoni is one of the most popular pizza toppings in American pizzerias.', '297', '2026-12-26 13:45:41.405793', 'Main Course'),
('e747017426', 'FUBA-7526', 'Mixed Vegetable Salad', 'mixed_vegetable_salad.png', 'A colourful combination of vegetables cooked together with mild spices and seasoning.', '40', '2026-12-26 14:06:12.264089', 'Vegetables'),
('e769e274a3', 'AHRW-3894', 'Frappuccino', 'frappuccino.jpg', 'Frappuccino is a line of blended iced coffee drinks sold by Starbucks. It consists of coffee or crÃ¨me base, blended with ice and ingredients such as flavored syrups and usually topped with whipped cream and or spices.', '130', '2026-12-26 14:02:24.948346', 'Beverages'),
('ebcf0e67e2', 'HPCY-6492', 'Kulcha', 'Kulcha.jpg', 'Soft and mildly crisp Indian leavened flatbread, baked until golden with a delicate texture.', '40', '2026-12-26 13:41:40.082050', 'Breads & Millets'),
('ec1051203c', 'ODEN-1760', 'Chicken 65', 'chicken_65.jpg', 'Spicy and crispy chicken bites seasoned with Indian spices and herbs.', '180', '2026-12-26 13:55:58.674212', 'Snacks & Starters'),
('ec44e25267', 'FTYQ-8912', 'Chicken Curry', 'chicken_curry.jpg', 'Tender chicken pieces cooked in a traditional onion and tomato gravy with aromatic Indian spices.', '180', '2026-12-26 13:45:41.405793', 'Main Course'),
('ee708e00ba', 'FCDM-7650', 'Gulab Jamun', 'gulab_jamun.jpg', 'Soft milk-based dumplings fried until golden and soaked in fragrant sugar syrup.', '50', '2026-12-26 14:07:34.743271', 'Desserts & Sweets'),
('f0347d3fa5', 'XWIG-4185', 'Cucumber Slices', 'cucumber_slices.png', 'Fresh  sliced cucumber for diet.', '35', '2026-12-26 14:06:12.264089', 'Vegetables'),
('f4f3c60871', 'KZBE-7852', 'Quinoa Salad', 'quinoa_salad.jpg', 'A nutritious salad made with fluffy quinoa, fresh vegetables and a light lemon dressing.', '100', '2026-12-26 14:00:46.435583', 'Salads'),
('f79ed61df7', 'TZKS-2967', 'Tomato Soup', 'tomato_soup.jpg', 'A warm and comforting soup prepared with ripe tomatoes, herbs and mild seasonings.', '70', '2026-12-26 13:58:32.839430', 'Soups'),
('f80083353a', 'HGSU-0824', 'Manchow Soup', 'vegetable_manchow_soup.jpg', 'A spicy Indo-Chinese soup prepared with vegetables, garlic and flavourful seasonings.', '90', '2026-12-26 13:58:32.839430', 'Soups')

-- --------------------------------------------------------

--

-- --------------------------------------------------------

-- Table structure for table `rpos_staff`
--

DROP TABLE IF EXISTS `rpos_staff`;
CREATE TABLE IF NOT EXISTS `rpos_staff` (
  `staff_id` int NOT NULL AUTO_INCREMENT,
  `staff_name` varchar(200) NOT NULL,
  `staff_number` varchar(200) NOT NULL,
  `staff_email` varchar(200) NOT NULL,
  `staff_password` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`staff_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `rpos_staff`
--

INSERT INTO `rpos_staff` (`staff_id`, `staff_name`, `staff_number`, `staff_email`, `staff_password`, `created_at`) VALUES
(2, 'Cashier Trevor', 'QEUY-9042', 'cashier@nutriserve.gmail.com', '903b21879b4a60fc9103c3334e4f6f62cf6c3a2d', '2022-09-04 16:11:30.581882');

--


-- Orders reference the customer and product tables.
ALTER TABLE `rpos_orders`
  ADD CONSTRAINT `CustomerOrder` FOREIGN KEY (`customer_id`) REFERENCES `rpos_customers` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `ProductOrder` FOREIGN KEY (`prod_id`) REFERENCES `rpos_products` (`prod_id`) ON DELETE CASCADE ON UPDATE CASCADE;

