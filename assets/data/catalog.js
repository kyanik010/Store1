(function (global) {
  'use strict';

  var SERVERS = [
    {
      key: 'neo',
      name: 'اشتراك sonix',
      tagline: 'بث مستقر وجودة 4K ⚡',
      desc: 'اشتراك sonix بجودة عالية وثبات فائق على الأجهزة المختلفة',
      logo: 'assets/images/brands/neo-logo.png',
      url: 'products.html?server=neo'
    },
    {
      key: 'vulture',
      name: 'اشتراك فولتشر',
      tagline: 'بث مستقر وجودة 4K ⚡',
      desc: 'اشتراك فولتشر عالي الثبات والجودة، يضم آلاف القنوات المباشرة ومكتبة ضخمة من الأفلام والمسلسلات مع تفعيل فوري وضمان شامل.',
      logo: 'assets/images/brands/vulture-logo.png',
      url: 'products.html?server=vulture'
    },
    {
      key: '4klike',
      name: 'اشتراك 4KLike',
      tagline: 'الباقة الاقتصادية ثبات فائق وجودة عالية',
      desc: 'الباقة الاقتصادية بثبات فائق وجودة عالية على جميع الأجهزة.',
      logo: 'assets/images/brands/4klike-logo.png',
      url: 'products.html?server=4klike'
    },
    {
      key: 'falcon',
      name: 'اشتراك فالكون',
      tagline: 'بث مستقر وجودة 4K ⚡',
      desc: 'سيرفر عالي الثبات والجودة، يضم آلاف القنوات المباشرة ومكتبة ضخمة من الأفلام والمسلسلات 4K / FHD.',
      logo: 'assets/images/brands/falcon-logo.png',
      url: 'products.html?server=falcon'
    },
    {
      key: 'xline',
      name: 'اشتراك Xline',
      tagline: 'الجودة عالية 4K حقيقي وثبات فائق',
      desc: 'سيرفر Xline للبث المباشر بجودة عالية وثبات فائق',
      logo: 'assets/images/brands/xline-logo.png',
      url: 'products.html?server=xline'
    }
  ];

  var PRODUCTS = [
    {
      id: '60',
      sku: 'SONIX-NEO-1M',
      title: 'اشتراك SONIX شهر',
      duration: 'شهر واحد',
      serverKey: 'neo',
      serverName: 'اشتراك sonix',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 50,
      oldPrice: null,
      image: 'assets/images/products/neo-1-month.png',
      url: 'product/neo-iptv-full-year-smart-tv-pc-84cf77eef7fd5/index.html'
    },
    {
      id: '52',
      sku: 'SONIX-NEO-3M',
      title: 'اشتراك SONIX 3 اشهور',
      duration: '3 أشهر',
      serverKey: 'neo',
      serverName: 'اشتراك sonix',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 99,
      oldPrice: null,
      image: 'assets/images/products/neo-3-months.png',
      url: 'product/neo-iptv-3-months-android-f4e0db97c3fc5/index.html'
    },
    {
      id: '53',
      sku: 'SONIX-NEO-6M',
      title: 'اشتراك SONIX 6 اشهور',
      duration: '6 أشهر',
      serverKey: 'neo',
      serverName: 'اشتراك sonix',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 149,
      oldPrice: null,
      image: 'assets/images/products/neo-6-months.png',
      url: 'product/neo-iptv-6-months-android-a4102823efe80/index.html'
    },
    {
      id: '54',
      sku: 'SONIX-NEO-12M',
      title: 'اشتراك SONIX سنة - كامل',
      duration: 'سنة كاملة',
      serverKey: 'neo',
      serverName: 'اشتراك sonix',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 280,
      oldPrice: null,
      image: 'assets/images/products/neo-1-year.png',
      url: 'product/neo-iptv-full-year-android-33deccea67d9d/index.html'
    },
    {
      id: '61',
      sku: 'SONIX-VULTURE-3M',
      title: 'اشتراك فولتشر 3 اشهر',
      duration: '3 أشهر',
      serverKey: 'vulture',
      serverName: 'اشتراك فولتشر',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 75,
      oldPrice: null,
      image: 'assets/images/products/vulture-3-months.png',
      url: 'product/vulture-tv-iptv-3-months-android-a2d7587848/index.html'
    },
    {
      id: '62',
      sku: 'SONIX-VULTURE-6M',
      title: 'اشتراك فولتشر 6 اشهر',
      duration: '6 أشهر',
      serverKey: 'vulture',
      serverName: 'اشتراك فولتشر',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 100,
      oldPrice: 120,
      image: 'assets/images/products/vulture-6-months.png',
      url: 'product/vulture-tv-iptv-6-months-android-324709168d/index.html'
    },
    {
      id: '63',
      sku: 'SONIX-VULTURE-12M',
      title: 'اشتراك فولتشر — سنة كاملة',
      duration: 'سنة كاملة',
      serverKey: 'vulture',
      serverName: 'اشتراك فولتشر',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 150,
      oldPrice: 170,
      image: 'assets/images/products/vulture-1-year.png',
      url: 'product/vulture-tv-iptv-1-year-android-807a68c08a/index.html'
    },
    {
      id: '70',
      sku: 'SONIX-4KLIKE-3M',
      title: 'اشتراك 4KLike لمدة 3 أشهر',
      duration: '3 أشهر',
      serverKey: '4klike',
      serverName: 'اشتراك 4KLike',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 35,
      oldPrice: null,
      image: 'assets/images/products/4klike-3-months.png',
      url: 'product/4klike-iptv-3-months/index.html'
    },
    {
      id: '76',
      sku: 'SONIX-4KLIKE-6M',
      title: 'اشتراك 4KLike لمدة 6 أشهر',
      duration: '6 أشهر',
      serverKey: '4klike',
      serverName: 'اشتراك 4KLike',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 75,
      oldPrice: null,
      image: 'assets/images/products/4klike-6-months.png',
      url: 'product/4klike-iptv-6-months/index.html'
    },
    {
      id: '72',
      sku: 'SONIX-4KLIKE-12M',
      title: 'اشتراك 4KLike لمدة سنة',
      duration: 'سنة كاملة',
      serverKey: '4klike',
      serverName: 'اشتراك 4KLike',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 100,
      oldPrice: null,
      image: 'assets/images/products/4klike-1-year.png',
      url: 'product/4klike-iptv-1-year/index.html'
    },
    {
      id: '25',
      sku: 'SONIX-FALCON-3M',
      title: 'اشتراك فالكون 3 أشهور',
      duration: '3 أشهر',
      serverKey: 'falcon',
      serverName: 'اشتراك فالكون',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 130,
      oldPrice: null,
      image: 'assets/images/products/falcon-3-months.png',
      url: 'product/ashtrak-falcon-iptv-3-androyd-x8kaql/index.html'
    },
    {
      id: '26',
      sku: 'SONIX-FALCON-6M',
      title: 'اشتراك فالكون 6 أشهور',
      duration: '6 أشهر',
      serverKey: 'falcon',
      serverName: 'اشتراك فالكون',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 180,
      oldPrice: 200,
      image: 'assets/images/products/falcon-6-months.png',
      url: 'product/ashtrak-falcon-iptv-6-androyd-by7gh7/index.html'
    },
    {
      id: '27',
      sku: 'SONIX-FALCON-12M',
      title: 'اشتراك فالكون سنة كامل',
      duration: 'سنة كاملة',
      serverKey: 'falcon',
      serverName: 'اشتراك فالكون',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 250,
      oldPrice: null,
      image: 'assets/images/products/falcon-1-year.png',
      url: 'product/ashtrak-falcon-iptv-12-androyd-gsac9a/index.html'
    },
    {
      id: '13',
      sku: 'SONIX-XLINE-3M',
      title: 'اشتراك Xline 3 أشهر',
      duration: '3 أشهر',
      serverKey: 'xline',
      serverName: 'اشتراك Xline',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 100,
      oldPrice: 130,
      image: 'assets/images/products/xline-3-months.jpg',
      url: 'product/xline-iptv-3-months/index.html'
    },
    {
      id: '14',
      sku: 'SONIX-XLINE-6M',
      title: 'اشتراك Xline 6 أشهر',
      duration: '6 أشهر',
      serverKey: 'xline',
      serverName: 'اشتراك Xline',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 150,
      oldPrice: 180,
      image: 'assets/images/products/xline-6-months.jpg',
      url: 'product/xline-iptv-6-months/index.html'
    },
    {
      id: '15',
      sku: 'SONIX-XLINE-12M',
      title: 'اشتراك Xline سنة',
      duration: 'سنة كاملة',
      serverKey: 'xline',
      serverName: 'اشتراك Xline',
      categories: ['android', 'apple', 'smart-tv'],
      categoryLabel: 'اجهزة الاندرويد',
      price: 250,
      oldPrice: 290,
      image: 'assets/images/products/xline-1-year.jpg',
      url: 'product/xline-iptv-1-year/index.html'
    }
  ];

  var byId = {};
  PRODUCTS.forEach(function (p) {
    byId[String(p.id)] = p;
  });

  global.SONIX_CATALOG = {
    servers: SERVERS,
    products: PRODUCTS,
    getById: function (id) {
      return byId[String(id)] || null;
    }
  };
})(window);
