const products = [
  {
    slug: 'hazels-coconut-bread', name: "Hazel's Coconut Bread", titleLead: "Hazel's", titleAccent: 'Coconut Bread', category: 'Special Breads', price: '₦2,500', tag: 'Real coconut',
    image: 'assets/images/client-products/hazels-coconut-bread-buns-01.png', gallery: ['assets/images/client-products/hazels-coconut-bread-buns-01.png'],
    headline: 'Soft. Fluffy. Aromatic. Deliciously Coconutty.',
    shortDescription: '<strong>Soft. Fluffy. Aromatic. Deliciously Coconutty.</strong> A premium, freshly baked loaf infused with the rich, natural flavour of coconut.',
    description: "Hazel's Coconut Bread is a premium, freshly baked loaf infused with the rich, natural flavour of coconut. Made with quality ingredients and real coconut, it has a soft, tender texture with a delightful coconut aroma and a gentle sweetness that makes every slice irresistible.",
    perfectFor: ['Breakfast with tea, coffee or chocolate', 'A quick and satisfying snack', 'Toast and sandwiches', "Children's lunch boxes", 'Sharing with family and friends'],
    whyLove: ['Freshly baked', 'Soft and fluffy texture', 'Rich natural coconut flavour', 'Deliciously aromatic', 'Made with quality ingredients', 'Perfect for the whole family'],
    storage: 'Keep sealed in a cool, dry place. For the best taste and texture, consume while fresh.',
    promise: "Every loaf is baked with care, quality and the unmistakable Hazel's touch.",
    highlights: [['Freshly baked', 'Made with quality ingredients'], ['Family favourite', 'Soft, fluffy and aromatic']],
    priceStatus: 'CLIENT CONFIRMED', imageStatus: 'Genuine/client-derived product imagery', contentStatus: 'CLIENT SUPPLIED',
    related: ['hazels-cinnamon-bread', 'hazels-butter-bread', 'hazels-family-loaf', 'cheese-roll']
  },
  {
    slug: 'hazels-sardine-bread', name: "Hazel's Sardine Bread", titleLead: "Hazel's", titleAccent: 'Sardine Bread', category: 'Special Breads', price: '₦2,500', tag: 'Savoury bread',
    image: 'assets/images/client-products/hazels-cheese-roll.png', gallery: ['assets/images/client-products/hazels-cheese-roll.png'],
    headline: 'Soft, Savoury & Satisfying.',
    shortDescription: '<strong>Soft, Savoury &amp; Satisfying.</strong> Freshly baked bread with a comforting savoury character for any time of day.',
    description: "Hazel's Sardine Bread brings together soft, freshly baked bread and a savoury flavour profile for a satisfying treat that's easy to enjoy at any time of the day. Soft, comforting and full of character, it's a delicious choice when you're craving something beyond the everyday loaf.",
    perfectFor: ['Breakfast', 'Quick snacks', 'School or office breaks', 'Sharing at home', 'Enjoying with your favourite drink'],
    whyLove: [], storage: '', promise: '',
    highlights: [['Soft & savoury', 'Comforting bread'], ['Anytime favourite', 'Easy to enjoy']],
    priceStatus: 'CLIENT CONFIRMED', imageStatus: 'Client-derived savoury bread image reused; distinct Sardine Bread photo recommended', contentStatus: 'WEBSITE COPY CREATED FROM CONFIRMED PRODUCT NAME',
    related: ['cheese-roll', 'hazels-coconut-bread', 'hazels-cinnamon-bread', 'hazels-butter-bread']
  },
  {
    slug: 'cheese-roll', name: 'Cheese Roll', titleLead: 'Cheese', titleAccent: 'Roll', category: 'Pastries', price: '₦2,500', tag: 'Rich & buttery',
    image: 'assets/images/client-products/hazels-cheese-roll.png', gallery: ['assets/images/client-products/hazels-cheese-roll.png'],
    headline: 'Soft, Fluffy & Irresistibly Satisfying',
    shortDescription: '<strong>Soft, Fluffy &amp; Irresistibly Satisfying.</strong> A beautifully rolled, golden-brown baked treat with rich savoury flavour.',
    description: 'Our Cheese Roll is a deliciously soft and fluffy baked treat, beautifully rolled and filled with rich, savoury ingredients. Golden-brown on the outside and tender on the inside, every bite delivers the perfect combination of buttery pastry and creamy goodness.',
    perfectFor: [],
    whyLove: ['Rich & Buttery', 'Soft & Fluffy — light, tender and satisfying with every bite', 'Freshly Baked — made with quality ingredients and baked fresh for that irresistible aroma and taste', 'Perfect Anytime — ideal for breakfast, school or office snacks, parties, meetings, or simply as a delicious treat with your favourite drink'],
    storage: '', promise: "Taste the Hazel's difference — we bake more than bread, we bake happiness.",
    highlights: [['Rich & buttery', 'Savoury and satisfying'], ['Soft & fluffy', 'Freshly baked']],
    priceStatus: 'CLIENT CONFIRMED', imageStatus: 'Genuine/client-derived product imagery', contentStatus: 'CLIENT SUPPLIED',
    related: ['hazels-sardine-bread', 'hazels-coconut-bread', 'hazels-cinnamon-bread', 'hazels-meat-pie-pack-5']
  },
  {
    slug: 'hazels-butter-bread', name: "Hazel's Butter Bread", titleLead: "Hazel's", titleAccent: 'Butter Bread', category: 'Breads', price: '₦2,500', tag: 'Family favourite',
    image: 'assets/images/client-products/hazels-round-bread-packaged-02.png', gallery: ['assets/images/client-products/hazels-round-bread-packaged-02.png'],
    headline: 'Soft. Rich. Comfortingly Delicious.',
    shortDescription: '<strong>Soft. Rich. Comfortingly Delicious.</strong> A soft and satisfying loaf with a rich, comforting character.',
    description: "Hazel's Butter Bread is a soft and satisfying loaf with a rich, comforting character. Freshly baked for an inviting texture and aroma, it's an easy family favourite that works beautifully from breakfast through to snack time.",
    perfectFor: ['Breakfast', 'Toast', 'Sandwiches', 'School and office lunch boxes', 'Everyday family meals'],
    whyLove: [], storage: '', promise: '',
    highlights: [['Soft & rich', 'Comforting character'], ['Family favourite', 'Everyday enjoyment']],
    priceStatus: 'CLIENT CONFIRMED', imageStatus: 'Genuine/client-derived packaged bread imagery; exact Butter Bread packaging confirmation recommended', contentStatus: 'WEBSITE COPY CREATED FROM CONFIRMED PRODUCT NAME',
    related: ['hazels-family-loaf', 'hazels-mini-bread', 'hazels-coconut-bread', 'hazels-sardine-bread']
  },
  {
    slug: 'hazels-family-loaf', name: "Hazel's Family Loaf", titleLead: "Hazel's", titleAccent: 'Family Loaf', category: 'Breads', price: '₦2,000', tag: 'Sliced or unsliced', variants: ['Sliced', 'Unsliced'],
    image: 'assets/images/client-products/hazels-regular-bread-packaged.png', gallery: ['assets/images/client-products/hazels-regular-bread-packaged.png'],
    headline: 'Everyday Freshness for the Whole Family.',
    shortDescription: '<strong>Everyday Freshness for the Whole Family.</strong> A soft, versatile everyday bread available sliced or unsliced.',
    description: "Hazel's Family Loaf is a soft, versatile everyday bread made for family tables. Enjoy it sliced for convenience or unsliced when you prefer to cut each serving just the way you like it.",
    perfectFor: ['Breakfast', 'Sandwiches', 'Toast', 'Lunch boxes', 'Family meals'],
    whyLove: [], storage: '', promise: '',
    highlights: [['Sliced or unsliced', 'One versatile loaf'], ['Family table', 'Everyday freshness']],
    priceStatus: 'CLIENT CONFIRMED', imageStatus: 'Genuine/client-derived packaged bread imagery', contentStatus: 'WEBSITE COPY CREATED FROM CONFIRMED PRODUCT NAME',
    related: ['hazels-butter-bread', 'hazels-mini-bread', 'hazels-coconut-bread', 'hazels-cinnamon-bread']
  },
  {
    slug: 'hazels-mini-bread', name: "Hazel's Mini Bread", titleLead: "Hazel's", titleAccent: 'Mini Bread', category: 'Breads', price: '₦700', tag: 'Convenient size',
    image: 'assets/images/client-products/hazels-round-bread-packaged-01.png', gallery: ['assets/images/client-products/hazels-round-bread-packaged-01.png'],
    headline: 'Small in Size. Big on Enjoyment.',
    shortDescription: '<strong>Small in Size. Big on Enjoyment.</strong> Familiar freshly baked comfort in a convenient smaller size.',
    description: "Hazel's Mini Bread brings the familiar softness and comfort of freshly baked bread in a convenient smaller size. It's a simple, satisfying option for individual servings, light meals and on-the-go enjoyment.",
    perfectFor: ['Individual servings', 'Breakfast', 'School snacks', 'Light meals', 'On-the-go enjoyment'],
    whyLove: [], storage: '', promise: '',
    highlights: [['Convenient size', 'Individual serving'], ['Easy enjoyment', 'For light meals']],
    priceStatus: 'CLIENT CONFIRMED', imageStatus: 'Genuine/client-derived packaged bread imagery; exact Mini Bread scale/photo confirmation recommended', contentStatus: 'WEBSITE COPY CREATED FROM CONFIRMED PRODUCT NAME',
    related: ['hazels-family-loaf', 'hazels-butter-bread', 'hazels-coconut-bread', 'hazels-chin-chin']
  },
  {
    slug: 'hazels-meat-pie-pack-5', name: "Hazel's Meat Pie — Pack of 5", titleLead: "Hazel's Meat Pie", titleAccent: '— Pack of 5', category: 'Pastries', price: '₦11,500', tag: 'Pack of 5', packQuantity: '5 pieces',
    image: 'assets/images/client-products/hazels-savoury-pastries-unconfirmed.png', gallery: ['assets/images/client-products/hazels-savoury-pastries-unconfirmed.png'],
    headline: 'Golden, Savoury & Made for Sharing.',
    shortDescription: '<strong>Golden, Savoury &amp; Made for Sharing.</strong> Five satisfying baked pastries for sharing, meetings and quick savoury treats.',
    description: "Hazel's Meat Pies are golden baked pastries with a satisfying savoury centre, prepared for those moments when you want something hearty and delicious. The five-piece pack makes them convenient for sharing, meetings, small gatherings or keeping a tasty snack close at hand.",
    perfectFor: ['Parties and small gatherings', 'Meetings', 'School or office snacks', 'Sharing with family and friends', 'Quick savoury treats'],
    whyLove: [], storage: '', promise: '',
    highlights: [['Pack of 5', 'Made for sharing'], ['Golden & savoury', 'A satisfying treat']],
    priceStatus: 'CLIENT CONFIRMED', imageStatus: 'Client-derived savoury pastry imagery assigned to confirmed Meat Pie product', contentStatus: 'WEBSITE COPY CREATED FROM CONFIRMED PRODUCT NAME',
    related: ['hazels-sausage-rolls-pack-5', 'cheese-roll', 'hazels-chin-chin', 'classic-small-chops-platter']
  },
  {
    slug: 'hazels-doughnuts-pack-5', name: "Hazel's Doughnuts — Pack of 5", titleLead: "Hazel's Doughnuts", titleAccent: '— Pack of 5', category: 'Pastries', price: '₦6,000', tag: 'Pack of 5', packQuantity: '5 pieces',
    image: 'assets/images/client-products/illustrative-donuts.png', gallery: ['assets/images/client-products/illustrative-donuts.png'],
    headline: 'Soft, Sweet & Delightfully Indulgent.',
    shortDescription: '<strong>Soft, Sweet &amp; Delightfully Indulgent.</strong> A five-piece pack made for sharing and sweet moments.',
    description: "Hazel's Doughnuts are soft, satisfying treats made for sweet moments. Whether shared with friends and family or enjoyed alongside your favourite drink, this five-piece pack is an easy choice for celebrations, meetings and everyday indulgence.",
    perfectFor: ['Parties', 'Meetings', 'Family treats', 'Sharing with friends', 'Tea or coffee breaks'],
    whyLove: [], storage: '', promise: '',
    highlights: [['Pack of 5', 'Made for sharing'], ['Soft & sweet', 'For delightful moments']],
    priceStatus: 'CLIENT CONFIRMED', imageStatus: 'Temporary/generated illustrative imagery', contentStatus: 'WEBSITE COPY CREATED FROM CONFIRMED PRODUCT NAME',
    related: ['chocolate-celebration-cake', 'hazels-chin-chin', 'fresh-orange-juice', 'hazels-meat-pie-pack-5']
  },
  {
    slug: 'hazels-sausage-rolls-pack-5', name: "Hazel's Sausage Rolls — Pack of 5", titleLead: "Hazel's Sausage Rolls", titleAccent: '— Pack of 5', category: 'Pastries', price: '₦6,000', tag: 'Pack of 5', packQuantity: '5 pieces',
    image: 'assets/images/client-products/illustrative-small-chops.png', gallery: ['assets/images/client-products/illustrative-small-chops.png'],
    headline: 'Golden, Savoury & Satisfying.',
    shortDescription: '<strong>Golden, Savoury &amp; Satisfying.</strong> Five easy-to-share savoury baked treats for gatherings and snack breaks.',
    description: "Hazel's Sausage Rolls are delicious savoury baked treats made for easy snacking and sharing. With their inviting golden exterior and satisfying savoury character, the five-piece pack is ideal for gatherings, office breaks or a convenient treat at home.",
    perfectFor: ['Parties', 'Meetings', 'School or office snacks', 'Sharing', 'Quick savoury bites'],
    whyLove: [], storage: '', promise: '',
    highlights: [['Pack of 5', 'Easy to share'], ['Golden & savoury', 'A satisfying snack']],
    priceStatus: 'CLIENT CONFIRMED', imageStatus: 'Temporary/generated illustrative small-chops imagery; final dedicated product photo recommended', contentStatus: 'WEBSITE COPY CREATED FROM CONFIRMED PRODUCT NAME',
    related: ['hazels-meat-pie-pack-5', 'cheese-roll', 'classic-small-chops-platter', 'hazels-chin-chin']
  },
  {
    slug: 'fresh-orange-juice', name: 'Fresh Orange Juice', titleLead: 'Fresh Orange', titleAccent: 'Juice', category: 'Fresh Juices', price: '₦3,000', tag: 'Refreshing',
    image: 'assets/images/client-products/illustrative-fresh-juices.png', gallery: ['assets/images/client-products/illustrative-fresh-juices.png'],
    headline: 'Bright, Refreshing & Full of Citrus Character.',
    shortDescription: '<strong>Bright, Refreshing &amp; Full of Citrus Character.</strong> A vibrant citrus drink for breakfast, baked treats or refreshing moments.',
    description: "Hazel's Fresh Orange Juice is a refreshing citrus drink with the bright, familiar flavour of orange. Served as a vibrant accompaniment to breakfast, baked treats or any moment that calls for something refreshing.",
    perfectFor: [], whyLove: [], storage: '', promise: '',
    highlights: [['Bright citrus', 'Refreshing character'], ['Easy pairing', 'With breakfast or treats']],
    priceStatus: 'CLIENT CONFIRMED', imageStatus: 'Temporary/generated illustrative multi-juice imagery; final dedicated Orange Juice photo recommended', contentStatus: 'WEBSITE COPY CREATED FROM CONFIRMED PRODUCT NAME',
    related: ['fresh-pineapple-juice', 'hazels-doughnuts-pack-5', 'hazels-coconut-bread', 'hazels-mini-bread']
  },
  {
    slug: 'fresh-pineapple-juice', name: 'Fresh Pineapple Juice', titleLead: 'Fresh Pineapple', titleAccent: 'Juice', category: 'Fresh Juices', price: '₦3,000', tag: 'Tropical',
    image: 'assets/images/client-products/illustrative-fresh-juices.png', gallery: ['assets/images/client-products/illustrative-fresh-juices.png'],
    headline: 'Tropical, Refreshing & Delicious.',
    shortDescription: '<strong>Tropical, Refreshing &amp; Delicious.</strong> A bright fruity drink for meals, pastries or enjoying on its own.',
    description: "Hazel's Fresh Pineapple Juice brings a bright tropical character to your day. Refreshing and enjoyable alongside meals, pastries or on its own, it's a delicious choice when you're in the mood for a fruity drink.",
    perfectFor: [], whyLove: [], storage: '', promise: '',
    highlights: [['Tropical character', 'Bright and fruity'], ['Refreshing choice', 'With meals or pastries']],
    priceStatus: 'CLIENT CONFIRMED', imageStatus: 'Temporary/generated illustrative multi-juice imagery; final dedicated Pineapple Juice photo recommended', contentStatus: 'WEBSITE COPY CREATED FROM CONFIRMED PRODUCT NAME',
    related: ['fresh-orange-juice', 'hazels-doughnuts-pack-5', 'hazels-coconut-bread', 'cheese-roll']
  },
  {
    slug: 'hazels-cinnamon-bread', name: "Hazel's Cinnamon Bread", titleLead: "Hazel's", titleAccent: 'Cinnamon Bread', category: 'Special Breads', price: 'Price on request', tag: 'Warm cinnamon',
    image: 'assets/images/client-products/hazels-spiral-bread-rolls.png', gallery: ['assets/images/client-products/hazels-spiral-bread-rolls.png'],
    headline: 'Soft. Fluffy. Fragrant. Perfectly Spiced.',
    shortDescription: '<strong>Soft. Fluffy. Fragrant. Perfectly Spiced.</strong> A freshly baked bread with warm cinnamon aroma, subtle sweetness and a tender texture.',
    description: "Hazel's Cinnamon Bread is a deliciously soft and freshly baked loaf infused with the warm, comforting aroma and flavour of cinnamon. Each bite combines a tender, fluffy bread texture with a subtle sweetness and beautiful cinnamon fragrance, making it an irresistible treat for breakfast, snacking, or anytime you crave something special.",
    perfectFor: ['Breakfast with tea, coffee or chocolate', 'Toasting with butter', 'School and office lunch boxes', 'Afternoon snacks', 'Enjoying straight from the pack'],
    whyLove: ['Soft and fluffy', 'Warm, aromatic cinnamon flavour', 'Lightly sweet and delicious', 'Freshly baked with quality ingredients', 'Great for the whole family'],
    storage: '', promise: 'Freshly baked, naturally delicious, and made with love in every loaf.',
    highlights: [['Perfectly spiced', 'Warm cinnamon aroma'], ['Soft & fluffy', 'Freshly baked']],
    priceStatus: 'NOT PROVIDED', imageStatus: 'Supplied product image assigned by client direction', contentStatus: 'CLIENT SUPPLIED',
    related: ['hazels-coconut-bread', 'hazels-sardine-bread', 'hazels-butter-bread', 'cheese-roll']
  },
  {
    slug: 'hazels-chin-chin', name: "Hazel's Chin Chin", titleLead: "Hazel's", titleAccent: 'Chin Chin', category: 'Ready-to-Eat Snacks', price: 'Price on request', tag: 'Resealable pack',
    image: 'assets/images/client-products/hazels-chin-chin-packaged.png', gallery: ['assets/images/client-products/hazels-chin-chin-packaged.png'],
    headline: 'Crunchy Bites Made for Sharing.',
    shortDescription: "<strong>Crunchy Bites Made for Sharing.</strong> Convenient Hazel's snack packs for everyday enjoyment and sharing.",
    description: "Hazel's Chin Chin offers crisp, bite-sized enjoyment in convenient branded resealable packs. Easy to serve and share, it is a familiar snack for everyday moments, visitors and celebrations.",
    perfectFor: ['Everyday snacking', 'Sharing with visitors', 'Office and school treats', 'Party snack tables'],
    whyLove: [], storage: '', promise: '',
    highlights: [['Ready to enjoy', 'Convenient snack pack'], ['Made for sharing', 'Everyday treat']],
    priceStatus: 'NOT PROVIDED', imageStatus: 'Genuine/client-derived product imagery', contentStatus: 'CLIENT DESCRIPTION REQUIRED',
    related: ['hazels-meat-pie-pack-5', 'hazels-sausage-rolls-pack-5', 'hazels-doughnuts-pack-5', 'hazels-mini-bread']
  },
  {
    slug: 'classic-small-chops-platter', name: 'Classic Small Chops Platter', titleLead: 'Classic Small', titleAccent: 'Chops Platter', category: 'Small Chops', price: 'Price on request', tag: 'Made for sharing',
    image: 'assets/images/client-products/illustrative-small-chops.png', gallery: ['assets/images/client-products/illustrative-small-chops.png'],
    headline: 'A Savoury Selection for Shared Moments.',
    shortDescription: '<strong>A Savoury Selection for Shared Moments.</strong> A varied platter direction for gatherings and celebrations.',
    description: 'A varied small-chops presentation for shared moments, gatherings and celebrations. It is an inviting savoury option when you want a selection that is easy for guests to enjoy together.',
    perfectFor: ['Parties and celebrations', 'Meetings', 'Sharing occasions'], whyLove: [], storage: '', promise: '',
    highlights: [['Made for sharing', 'Occasion platter'], ['Celebration-ready', 'Varied presentation']],
    priceStatus: 'NOT PROVIDED', imageStatus: 'Temporary/generated illustrative imagery', contentStatus: 'CLIENT DESCRIPTION REQUIRED',
    related: ['hazels-meat-pie-pack-5', 'hazels-sausage-rolls-pack-5', 'fresh-orange-juice', 'chocolate-celebration-cake']
  },
  {
    slug: 'chocolate-celebration-cake', name: 'Chocolate Celebration Cake', titleLead: 'Chocolate', titleAccent: 'Celebration Cake', category: 'Cakes', price: 'Price on request', tag: 'Celebration favourite',
    image: 'assets/images/client-products/illustrative-celebration-cake.png', gallery: ['assets/images/client-products/illustrative-celebration-cake.png'],
    headline: 'A Rich Centrepiece for Special Moments.',
    shortDescription: '<strong>A Rich Centrepiece for Special Moments.</strong> A chocolate celebration-cake direction for birthdays and gatherings.',
    description: 'A rich chocolate celebration-cake presentation designed to bring a memorable centrepiece to birthdays, milestones and special gatherings.',
    perfectFor: ['Birthdays', 'Milestone celebrations', 'Special gatherings'], whyLove: [], storage: '', promise: '',
    highlights: [['Made for occasions', 'Celebration centrepiece'], ['Chocolate styling', 'For special moments']],
    priceStatus: 'NOT PROVIDED', imageStatus: 'Temporary/generated illustrative imagery', contentStatus: 'CLIENT DESCRIPTION REQUIRED',
    related: ['hazels-doughnuts-pack-5', 'classic-small-chops-platter', 'fresh-orange-juice', 'fresh-pineapple-juice']
  }
];

const categories = [
  { name: 'Cakes', image: products[14].image }, { name: 'Breads', image: products[4].image },
  { name: 'Pastries', image: products[2].image }, { name: 'Snacks', image: products[12].image },
  { name: 'Small Chops', image: products[13].image }, { name: 'Fresh Juices', image: products[9].image }
];

const testimonials = [
  ['Amaka O.', 'Gwarimpa', '“The cake looked elegant and tasted even better. Everyone asked where it came from.”'],
  ['Tolu A.', 'Abuja', '“The small chops arrived fresh, crisp and beautifully packed for our family gathering.”'],
  ['Ifeoma N.', 'Jabi', '“That pineapple ginger juice is bright, fresh and genuinely tastes homemade.”'],
  ['Chidi E.', 'Wuse', '“The special bread stayed soft and flavourful. It has become a breakfast favourite.”'],
  ['Zainab M.', 'Maitama', '“Responsive service, careful presentation and delicious pastries. Such a lovely experience.”'],
  ['Bisi K.', 'Life Camp', '“Our cupcake box was a hit—beautiful colours, balanced sweetness and perfect portions.”']
];

const productUrl = product => `product.html?product=${encodeURIComponent(product.slug)}`;
const findProduct = slug => products.find(product => product.slug === slug);

function brand() {
  return `<a class="brand" href="index.html" aria-label="Hazel's Treats & Confectioneries home"><img class="brand-logo" src="assets/images/brand/hazels-official-logo.png" alt="Hazel's Treats & Confectioneries"></a>`;
}

function header() {
  const page = document.body.dataset.page;
  return `<header class="site-header"><div class="header-inner section-shell">${brand()}<nav class="main-nav" id="main-nav"><a class="${page === 'home' ? 'active' : ''}" href="index.html">Home</a><a class="${page === 'about' ? 'active' : ''}" href="about.html">About us</a><a class="${page === 'shop' ? 'active' : ''}" href="shop.html">Shop</a><a class="${page === 'contact' ? 'active' : ''}" href="contact.html">Contact</a></nav><div class="header-actions"><button class="icon-button search-button" aria-label="Search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/></svg></button><a class="icon-button cart-link" href="shop.html" aria-label="Shopping cart, 0 items"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 8.5h11l1 11h-13l1-11Z"/><path d="M9 9V6.5a3 3 0 0 1 6 0V9"/></svg><span class="cart-count">0</span></a><a class="button button-primary header-order" href="https://wa.me/2348037763989">Order now <span>↗</span></a><button class="menu-toggle" id="menu-toggle" aria-label="Open menu" aria-expanded="false"><span></span><span></span><span></span></button></div></div></header>`;
}

function footer() {
  return `<footer class="site-footer"><div class="footer-grid section-shell"><div class="footer-brand">${brand()}<p>Fresh, natural bakery, confectionery, savoury foods and vibrant drinks—beautifully made in Gwarimpa, Abuja.</p></div><details class="footer-col" open><summary><h3>Explore</h3></summary><div class="footer-links"><a href="index.html">Home</a><a href="about.html">About us</a><a href="shop.html">Shop</a><a href="contact.html">Contact us</a><a href="#">My account</a><a href="#">Cart</a></div></details><details class="footer-col" open><summary><h3>Shop categories</h3></summary><div class="footer-links"><a href="shop.html">Cakes</a><a href="shop.html">Breads</a><a href="shop.html">Special Breads</a><a href="shop.html">Pastries</a><a href="shop.html">Ready-to-Eat Snacks</a><a href="shop.html">Small Chops</a><a href="shop.html">Fresh Juices</a></div></details><details class="footer-col footer-contact" open><summary><h3>Visit & contact</h3></summary><div class="footer-links"><p>Plot 74, 1st Avenue<br>Gwarimpa, FCT Abuja, Nigeria</p><a class="footer-phone" href="tel:+2348037763989" aria-label="Call Hazel's">+234 803 776 3989</a><div class="footer-socials" aria-label="Hazel's social and contact links"><a href="https://wa.me/2348037763989" target="_blank" rel="noopener noreferrer" aria-label="Chat with Hazel's on WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 11.7a8.5 8.5 0 0 1-12.6 7.5L3.5 20.5l1.3-4.2a8.5 8.5 0 1 1 15.7-4.6Z"/><path d="M8.2 7.7c.3-.6.6-.6.9-.6h.5c.2 0 .4.1.5.4l.9 2c.1.3.1.5-.1.7l-.7.9c-.2.2-.1.4 0 .6.7 1.2 1.7 2.2 3 2.8.3.1.5.1.7-.1l.9-1.1c.2-.2.4-.3.7-.2l2 .9c.3.1.4.3.4.5 0 .3-.2 1.6-.8 2.2-.6.6-1.5.9-2.4.7-1.1-.2-2.5-.7-4.2-2.1-2-1.7-3.3-3.8-3.7-4.9-.4-1.1 0-2.1.4-2.7Z"/></svg></a><a href="mailto:hazelsconfectionery@gmail.com" aria-label="Email Hazel's"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></a><a href="https://www.instagram.com/bakeryandpastriesbyhazel" target="_blank" rel="noopener noreferrer" aria-label="Hazel's on Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle class="icon-fill" cx="17.4" cy="6.7" r="1"/></svg></a><a href="https://www.tiktok.com/@hazelbakes" target="_blank" rel="noopener noreferrer" aria-label="Hazel's on TikTok"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 4v10.1a4.3 4.3 0 1 1-3.6-4.2v3a1.5 1.5 0 1 0 .6 1.2V4h3Z"/><path d="M14.5 4c.5 2.6 2 4.1 4.5 4.5v3c-2-.2-3.4-.9-4.5-2"/></svg></a></div><a class="footer-alt-email" href="mailto:ladygoldagba@yahoo.com">Alternative email: ladygoldagba@yahoo.com</a></div></details></div><div class="footer-bottom section-shell"><span>© 2026 Hazel's Treats & Confectioneries Ltd. | Made by <a class="midr-credit" href="https://www.midrtech.com/" target="_blank" rel="noopener noreferrer">MIDR</a></span><span>Freshly made in Gwarimpa, Abuja.</span></div></footer>`;
}

function productCard(product) {
  const url = productUrl(product);
  return `<article class="product-card" data-category="${product.category}" data-product="${product.slug}"><div class="product-media"><a href="${url}" aria-label="View ${product.name}"><img src="${product.image}" alt="${product.name}"><span class="product-tag">${product.tag}</span></a><button class="quick-add" aria-label="Add ${product.name} to cart" type="button"><span class="cart-plus">+</span><span class="add-label">Add to cart</span></button></div><div class="product-meta"><small>${product.category}</small><h3><a href="${url}">${product.name}</a></h3><div class="product-price">${product.price}</div></div></article>`;
}

function detailSection(title, content, open = false) {
  if (!content || (Array.isArray(content) && !content.length)) return '';
  const body = Array.isArray(content) ? `<ul>${content.map(item => `<li>${item}</li>`).join('')}</ul>` : `<p>${content}</p>`;
  return `<details${open ? ' open' : ''}><summary>${title}</summary>${body}</details>`;
}

function renderProductDetail() {
  const root = document.querySelector('#product-detail-view');
  if (!root) return;
  const requestedSlug = new URLSearchParams(window.location.search).get('product') || 'hazels-coconut-bread';
  const product = findProduct(requestedSlug) || findProduct('hazels-coconut-bread');
  document.title = `${product.name} — Hazel's Treats`;
  document.querySelector('meta[name="description"]')?.setAttribute('content', product.shortDescription.replace(/<[^>]+>/g, ''));
  document.querySelector('#product-badge').textContent = product.tag;
  const mainImage = document.querySelector('#detail-image');
  mainImage.src = product.image;
  mainImage.alt = product.name;
  const thumbnails = document.querySelector('#product-thumbnails');
  if (product.gallery.length > 1) {
    thumbnails.hidden = false;
    thumbnails.style.gridTemplateColumns = `repeat(${Math.min(product.gallery.length, 3)},1fr)`;
    thumbnails.innerHTML = product.gallery.map((image, index) => `<button aria-label="View ${product.name} image ${index + 1}"><img src="${image}" alt="${product.name} view ${index + 1}"></button>`).join('');
  } else {
    thumbnails.hidden = true;
    thumbnails.innerHTML = '';
  }
  document.querySelector('#product-breadcrumb-category').textContent = product.category;
  document.querySelector('#product-breadcrumb-name').textContent = product.name;
  document.querySelector('#product-category').textContent = product.category;
  document.querySelector('#product-title').innerHTML = `${product.titleLead}<br><em>${product.titleAccent}</em>`;
  document.querySelector('#product-price').textContent = product.price;
  document.querySelector('#product-short-description').innerHTML = product.shortDescription;
  const option = document.querySelector('#product-option');
  if (product.variants?.length) {
    option.hidden = false;
    option.innerHTML = `<label for="product-variant">Choose an option</label><select id="product-variant">${product.variants.map(variant => `<option>${variant}</option>`).join('')}</select>`;
  } else {
    option.hidden = true;
    option.innerHTML = '';
  }
  document.querySelector('#product-whatsapp').href = `https://wa.me/2348037763989?text=${encodeURIComponent(`Hello Hazel's, I would like to order ${product.name}.`)}`;
  document.querySelector('#product-highlights').innerHTML = product.highlights.map((highlight, index) => `<div><span>${index === 0 ? '✦' : '♡'}</span><p><strong>${highlight[0]}</strong><br>${highlight[1]}</p></div>`).join('');
  const information = [product.storage, product.promise ? `<strong>${product.promise}</strong>` : ''].filter(Boolean).join('</p><p>');
  document.querySelector('#product-details').innerHTML = [
    detailSection('Description', product.description, true),
    detailSection('Perfect for', product.perfectFor),
    detailSection("Why you'll love it", product.whyLove),
    detailSection(product.promise ? "Storage & Hazel's promise" : 'Storage / product information', information)
  ].join('');
  const relatedProducts = product.related.map(findProduct).filter(Boolean).slice(0, 4);
  document.querySelector('#related-products').innerHTML = relatedProducts.map(productCard).join('');
  wireCart();
  wireThumbnails();
}

document.querySelector('#site-header').innerHTML = header();
document.querySelector('#site-footer').innerHTML = footer();
document.body.insertAdjacentHTML('beforeend', `<button class="back-to-top" id="back-to-top" type="button" aria-label="Back to top"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 14 6-6 6 6"/></svg></button>`);
const backToTop = document.querySelector('#back-to-top');
const updateBackToTop = () => {
  const footerVisible = document.querySelector('.site-footer').getBoundingClientRect().top < window.innerHeight - 12;
  backToTop.classList.toggle('visible', window.scrollY > 520 && !footerVisible);
};
window.addEventListener('scroll', updateBackToTop, { passive: true });
updateBackToTop();
backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' }));
if (window.matchMedia('(max-width:620px)').matches) document.querySelectorAll('.site-footer details.footer-col').forEach(section => section.removeAttribute('open'));
document.querySelector('#menu-toggle')?.addEventListener('click', event => {
  const open = document.querySelector('#main-nav').classList.toggle('open');
  event.currentTarget.setAttribute('aria-expanded', String(open));
});

const categoryGrid = document.querySelector('#category-grid');
if (categoryGrid) categoryGrid.innerHTML = categories.map(category => `<a class="category-card" href="shop.html"><img src="${category.image}" alt="${category.name}" loading="lazy"><div><h3>${category.name}</h3><span>↗</span></div></a>`).join('');

const featured = document.querySelector('#featured-products');
if (featured) featured.innerHTML = ['hazels-coconut-bread', 'cheese-roll', 'hazels-family-loaf', 'hazels-chin-chin'].map(findProduct).map(productCard).join('');

const shop = document.querySelector('#shop-products');
const filters = document.querySelector('#category-filters');
if (shop && filters) {
  const names = ['All products', ...new Set(products.map(product => product.category))];
  filters.innerHTML = names.map((name, index) => `<button class="${index === 0 ? 'active' : ''}" data-filter="${name}"><span>${name}</span><span>${index === 0 ? products.length : products.filter(product => product.category === name).length}</span></button>`).join('');
  const render = (filter = 'All products') => {
    const shown = filter === 'All products' ? products : products.filter(product => product.category === filter);
    shop.innerHTML = shown.map(productCard).join('');
    document.querySelector('#result-count').textContent = shown.length;
    wireCart();
  };
  render();
  filters.addEventListener('click', event => {
    const button = event.target.closest('button');
    if (!button) return;
    filters.querySelectorAll('button').forEach(item => item.classList.remove('active'));
    button.classList.add('active');
    render(button.dataset.filter);
    if (window.innerWidth <= 1100) {
      document.querySelector('.shop-sidebar').classList.remove('open');
      document.querySelector('#filter-toggle').setAttribute('aria-expanded', 'false');
    }
  });
  document.querySelector('#filter-toggle')?.addEventListener('click', event => {
    document.querySelector('.shop-sidebar').classList.add('open');
    event.currentTarget.setAttribute('aria-expanded', 'true');
  });
  document.querySelector('#close-filters')?.addEventListener('click', () => {
    document.querySelector('.shop-sidebar').classList.remove('open');
    document.querySelector('#filter-toggle').setAttribute('aria-expanded', 'false');
  });
}

const track = document.querySelector('#testimonial-track');
let slide = 0;
if (track) {
  track.innerHTML = testimonials.map(testimonial => `<article class="testimonial-card"><div class="stars" aria-label="Five stars">★★★★★</div><blockquote>${testimonial[2].replace(/^“|”$/g, '')}</blockquote><footer><span aria-hidden="true">${testimonial[0][0]}</span><div><strong>${testimonial[0]}</strong><br><small>${testimonial[1]}</small></div></footer></article>`).join('');
  const move = direction => {
    const per = window.innerWidth < 621 ? 1 : window.innerWidth < 981 ? 2 : 3;
    slide = Math.max(0, Math.min(slide + direction, testimonials.length - per));
    track.style.transform = `translateX(calc(-${slide} * ((100% + 20px) / ${per})))`;
  };
  document.querySelector('#prev-testimonial').addEventListener('click', () => move(-1));
  document.querySelector('#next-testimonial').addEventListener('click', () => move(1));
  window.addEventListener('resize', () => { slide = 0; track.style.transform = 'none'; });
}

let cart = 0;
function wireCart() {
  document.querySelectorAll('.quick-add').forEach(button => {
    if (button.dataset.wired) return;
    button.dataset.wired = 'true';
    button.addEventListener('click', () => {
      cart += 1;
      const counter = document.querySelector('.cart-count');
      counter.textContent = cart;
      document.querySelector('.cart-link').setAttribute('aria-label', `Shopping cart, ${cart} item${cart === 1 ? '' : 's'}`);
      button.classList.add('added');
      button.querySelector('.cart-plus').textContent = '✓';
      button.querySelector('.add-label').textContent = 'Added';
      setTimeout(() => {
        button.classList.remove('added');
        button.querySelector('.cart-plus').textContent = '+';
        button.querySelector('.add-label').textContent = 'Add to cart';
      }, 1000);
    });
  });
}

function wireThumbnails() {
  document.querySelectorAll('.thumbnail-row button').forEach(button => button.addEventListener('click', () => {
    const thumbnail = button.querySelector('img');
    const detail = document.querySelector('#detail-image');
    if (detail && thumbnail) {
      detail.src = thumbnail.src;
      detail.alt = thumbnail.alt;
    }
  }));
}

function wireProductPurchase() {
  const quantity = document.querySelector('.quantity');
  const purchase = document.querySelector('.primary-purchase');
  if (!quantity || !purchase || purchase.dataset.wired) return;
  const value = quantity.querySelector('span');
  const controls = quantity.querySelectorAll('button');
  controls[0]?.addEventListener('click', () => { value.textContent = String(Math.max(1, Number(value.textContent) - 1)); });
  controls[1]?.addEventListener('click', () => { value.textContent = String(Number(value.textContent) + 1); });
  purchase.dataset.wired = 'true';
  purchase.addEventListener('click', () => {
    cart += Number(value.textContent);
    const counter = document.querySelector('.cart-count');
    counter.textContent = cart;
    document.querySelector('.cart-link').setAttribute('aria-label', `Shopping cart, ${cart} item${cart === 1 ? '' : 's'}`);
    const original = purchase.innerHTML;
    purchase.innerHTML = 'Added to cart <span>✓</span>';
    setTimeout(() => { purchase.innerHTML = original; }, 1000);
  });
}

renderProductDetail();
wireCart();
wireThumbnails();
wireProductPurchase();
document.querySelector('#contact-form')?.addEventListener('submit', event => {
  event.preventDefault();
  const message = event.target.querySelector('textarea')?.value.trim() || 'I would like to make an enquiry.';
  window.location.href = `https://wa.me/2348037763989?text=${encodeURIComponent(`Hello Hazel's, ${message}`)}`;
});

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
if (!reducedMotion.matches && 'IntersectionObserver' in window) {
  document.body.classList.add('motion-enabled');
  const targets = document.querySelectorAll('main > section:not(.hero):not(.shop-hero)');
  targets.forEach((target, index) => {
    target.classList.add('motion-section');
    target.style.setProperty('--motion-order', String(index % 4));
  });
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      observer.unobserve(entry.target);
    });
  }, { rootMargin: '20% 0px 20% 0px', threshold: 0 });
  targets.forEach(target => observer.observe(target));
}
