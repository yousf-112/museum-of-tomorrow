(() => {
  "use strict";

  const exhibits = [
    {
      id: "personal-computer",
      number: "001",
      title: "الحاسوب الشخصي",
      category: "الحوسبة",
      type: "historical",
      typeLabel: "قطعة تاريخية",
      period: "من سبعينيات القرن العشرين",
      icon: "⌘",
      art: "computer",
      summary: "من أجهزة محدودة الإمكانات إلى أداة أصبحت جزءاً أساسياً من العمل والتعلم والحياة اليومية.",
      story: "لم يظهر الحاسوب الشخصي بوصفه جهازاً واحداً صنعه شخص واحد؛ بل كان نتيجة تطور طويل في الإلكترونيات والمعالجات وواجهات الاستخدام. ساعدت الحواسيب الأصغر والأقل كلفة على نقل القدرة الحاسوبية من المؤسسات المتخصصة إلى المنازل والمكاتب.",
      evolution: "بدأت الرحلة بأجهزة مبكرة موجهة للهواة والمهتمين بالتقنية، ثم تطورت إلى أجهزة أكثر سهولة وانتشاراً. ومع تطور المعالجات وأنظمة التشغيل ووسائل التخزين والاتصال، تحوّل الحاسوب الشخصي إلى منصة متعددة الاستخدامات.",
      importance: "غيّر الحاسوب الشخصي طريقة إنتاج المعلومات وتبادلها والتعلم والعمل والإبداع. كما مهّد لانتشار البرمجيات الشخصية والإنترنت والخدمات الرقمية التي نعتمد عليها اليوم."
    },
    {
      id: "mobile-phone",
      number: "002",
      title: "تطور الهواتف المحمولة",
      category: "الاتصالات",
      type: "historical",
      typeLabel: "قطعة تاريخية",
      period: "من الاتصالات المتنقلة إلى الهواتف الذكية",
      icon: "▯",
      art: "phone",
      summary: "رحلة انتقال الهاتف من جهاز للاتصال الصوتي إلى بوابة محمولة للمعرفة والتواصل والخدمات الرقمية.",
      story: "أتاحت الهواتف المحمولة الاتصال بعيداً عن الخطوط الثابتة. ومع مرور الوقت، تحسنت الشبكات والبطاريات والشاشات وأصبحت الأجهزة أصغر وأكثر قدرة على معالجة البيانات.",
      evolution: "انتقلت الأجهزة من الاتصال الصوتي المحدود إلى الرسائل النصية، ثم إلى الهواتف المزودة بشاشات ملونة وكاميرات واتصال بالإنترنت. ودمجت الهواتف الذكية وظائف عديدة في جهاز واحد.",
      importance: "أصبح الهاتف المحمول أداة يومية للتواصل والوصول إلى المعلومات والتصوير والملاحة والخدمات، وأسهم في تغيير طبيعة الاتصال والعمل والحياة الاجتماعية."
    },
    {
      id: "robotics",
      number: "003",
      title: "الروبوتات",
      category: "الروبوتات",
      type: "historical",
      typeLabel: "تقنية قائمة",
      period: "تطورات صناعية وبحثية متتابعة",
      icon: "◉",
      art: "robot",
      summary: "أنظمة آلية تنفذ مهاماً محددة، من خطوط الإنتاج إلى المختبرات والخدمات والاستكشاف.",
      story: "تطورت الروبوتات من أنظمة ميكانيكية مبرمجة لتنفيذ حركات متكررة إلى منصات تجمع بين الحساسات والتحكم والحوسبة، وتستطيع التفاعل مع بيئات أكثر تنوعاً.",
      evolution: "بدأ الاستخدام الصناعي الحديث للروبوتات في المهام المتكررة داخل المصانع، ثم توسع إلى الروبوتات الطبية والخدمية والتعليمية والاستكشافية، مع تطور أنظمة الاستشعار والتحكم.",
      importance: "تساعد الروبوتات على تنفيذ مهام دقيقة أو متكررة أو صعبة في بيئات مختلفة، وتفتح مجالات جديدة للتعاون بين الإنسان والآلة."
    },
    {
      id: "virtual-reality",
      number: "004",
      title: "تقنيات الواقع الافتراضي",
      category: "التقنيات الغامرة",
      type: "historical",
      typeLabel: "تقنية قائمة",
      period: "من التجارب المبكرة إلى البيئات التفاعلية",
      icon: "◇",
      art: "vr",
      summary: "تقنيات تنشئ بيئات رقمية تفاعلية تسمح للمستخدم باستكشاف عوالم ومحاكاة تجارب مختلفة.",
      story: "يعتمد الواقع الافتراضي على عرض بيئة رقمية تحيط بمجال رؤية المستخدم، مع تتبع الحركة وتحديث المشهد بما يعزز الإحساس بالتواجد داخل البيئة الافتراضية.",
      evolution: "تدرجت التقنية من أجهزة وتجارب بحثية مبكرة إلى نظارات أكثر خفة ودقة، مع تطور الشاشات والحساسات ووحدات المعالجة وأدوات التفاعل.",
      importance: "تستخدم التقنية في التدريب والتعليم والمحاكاة والتصميم والترفيه، وتتيح تجربة مواقف يصعب أو يكلف تنفيذها في العالم الحقيقي."
    },
    {
      id: "future-city",
      number: "005",
      title: "مدينة المستقبل الذكية",
      category: "مدن المستقبل",
      type: "speculative",
      typeLabel: "تصور مستقبلي",
      period: "سيناريو تخيلي",
      icon: "⌂",
      art: "city",
      summary: "تصور لمدينة توظف البيانات والطاقة النظيفة والتنقل الذكي لتحسين جودة الحياة وإدارة الموارد.",
      story: "هذه القطعة ليست مدينة قائمة بعينها، بل تصور افتراضي يستكشف كيف يمكن أن تتغير المدن عندما تتكامل أنظمة النقل والطاقة والمباني والخدمات الرقمية.",
      evolution: "يمكن تخيل مراحل تبدأ بالمباني الأكثر كفاءة، ثم شبكات نقل مترابطة، ثم إدارة مرنة للطاقة والمياه والنفايات، وصولاً إلى خدمات حضرية تتكيف مع احتياجات السكان.",
      importance: "يساعد هذا التصور على مناقشة فرص التخطيط الحضري المستدام، كما يطرح أسئلة عن الخصوصية والعدالة الرقمية وإتاحة الخدمات للجميع."
    },
    {
      id: "adaptive-home",
      number: "006",
      title: "المنزل المتكيف",
      category: "مدن المستقبل",
      type: "speculative",
      typeLabel: "تصور مستقبلي",
      period: "فكرة مستقبلية متخيلة",
      icon: "✧",
      art: "future",
      summary: "فكرة افتراضية لمنزل يتعلم أنماط استخدام الطاقة والإضاءة والراحة ويقترح ضبطها وفق احتياجات سكانه.",
      story: "يعرض هذا المفهوم احتمال تطور المنازل الذكية نحو أنظمة أكثر تكاملاً. إنه تصور تخيلي للنقاش وليس وصفاً لمنتج محدد أو تقنية مكتملة.",
      evolution: "يمكن تخيل انتقال المنزل من أجهزة منفصلة قابلة للتحكم عن بعد إلى منظومة مترابطة تتبادل البيانات، ثم إلى أنظمة مساعدة تتعلم تفضيلات السكان مع إبقاء التحكم والقرار النهائي لهم.",
      importance: "يفتح المفهوم نقاشاً حول كفاءة الطاقة والراحة وسهولة الاستخدام، إضافة إلى أهمية حماية بيانات المنزل ومنع الاعتماد المفرط على الأنظمة الآلية."
    }
  ];

  const esc = (value) => String(value).replace(/[&<>"']/g, (char) => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
  }[char]));

  const artwork = (item, large) => {
    const sizeClass = large ? "detail-art" : "card-art";
    return '<div class="' + sizeClass + ' card-art--' + esc(item.art) + '" role="img" aria-label="رسم توضيحي تجريدي: ' + esc(item.title) + '">' +
      '<span class="card-number">EXHIBIT / ' + esc(item.number) + '</span>' +
      '<span class="card-art-icon" aria-hidden="true">' + esc(item.icon) + '</span></div>';
  };

  const card = (item) => {
    const badgeClass = item.type === "speculative" ? "type-badge type-badge--speculative" : "type-badge";
    return '<article class="exhibit-card">' +
      artwork(item, false) +
      '<div class="card-body">' +
        '<div class="card-meta"><span class="card-category">' + esc(item.category) + '</span><span class="' + badgeClass + '">' + esc(item.typeLabel) + '</span></div>' +
        '<h3>' + esc(item.title) + '</h3>' +
        '<p>' + esc(item.summary) + '</p>' +
        '<a class="card-link" href="exhibit.html?id=' + encodeURIComponent(item.id) + '">اكتشف القطعة <span aria-hidden="true">←</span></a>' +
      '</div></article>';
  };

  const renderIndex = () => {
    const grid = document.getElementById("exhibit-grid");
    const search = document.getElementById("exhibit-search");
    const count = document.getElementById("visible-count");
    if (!grid || !search || !count) return;

    let activeCategory = "all";
    const draw = () => {
      const query = search.value.trim().toLocaleLowerCase("ar");
      const filtered = exhibits.filter((item) => {
        const matchesCategory = activeCategory === "all" || item.category === activeCategory;
        const searchable = (item.title + " " + item.summary + " " + item.category).toLocaleLowerCase("ar");
        return matchesCategory && searchable.includes(query);
      });
      count.textContent = String(filtered.length).padStart(2, "0");
      grid.innerHTML = filtered.length
        ? filtered.map(card).join("")
        : '<div class="empty-state">لا توجد قطع تطابق البحث الحالي. جرّب كلمة أخرى أو ألغِ التصفية.</div>';
    };

    document.querySelectorAll("[data-filter]").forEach((button) => {
      button.addEventListener("click", () => {
        activeCategory = button.getAttribute("data-filter") || "all";
        document.querySelectorAll("[data-filter]").forEach((other) => {
          const selected = other === button;
          other.classList.toggle("is-active", selected);
          other.setAttribute("aria-pressed", selected ? "true" : "false");
        });
        draw();
      });
    });

    search.addEventListener("input", draw);
    draw();
  };

  const renderDetail = () => {
    const container = document.getElementById("detail-content");
    if (!container) return;
    const params = new URLSearchParams(window.location.search);
    const selected = exhibits.find((item) => item.id === params.get("id"));

    if (!selected) {
      container.innerHTML = '<a class="back-link" href="index.html#collection">→ العودة إلى المعروضات</a>' +
        '<section class="not-found"><p class="eyebrow">EXHIBIT NOT FOUND</p><h1>لم نعثر على هذه القطعة</h1>' +
        '<p>قد يكون الرابط غير صحيح أو أن القطعة غير موجودة في النموذج التجريبي.</p>' +
        '<a class="button button-primary" href="index.html#collection">العودة إلى المتحف</a></section>';
      return;
    }

    const badgeClass = selected.type === "speculative" ? "type-badge type-badge--speculative" : "type-badge";
    container.innerHTML =
      '<a class="back-link" href="index.html#collection">→ العودة إلى المعروضات</a>' +
      '<section class="detail-hero">' +
        artwork(selected, true) +
        '<div class="detail-copy">' +
          '<p class="eyebrow"><span class="eyebrow-line"></span> بطاقة قطعة رقم ' + esc(selected.number) + '</p>' +
          '<div class="detail-info"><span class="card-category">' + esc(selected.category) + '</span><span class="' + badgeClass + '">' + esc(selected.typeLabel) + '</span></div>' +
          '<h1>' + esc(selected.title) + '</h1>' +
          '<p class="detail-summary">' + esc(selected.summary) + '</p>' +
          '<p class="footer-caption">' + esc(selected.period) + '</p>' +
        '</div>' +
      '</section>' +
      '<section class="detail-section"><h2>قصة القطعة</h2><p>' + esc(selected.story) + '</p></section>' +
      '<section class="detail-section"><h2>رحلة التطور</h2><p>' + esc(selected.evolution) + '</p></section>' +
      '<section class="detail-section"><h2>الأهمية والتأثير</h2><p>' + esc(selected.importance) + '</p></section>' +
      '<div class="detail-bottom"><a class="button button-primary" href="index.html#collection">العودة إلى المعروضات <span aria-hidden="true">←</span></a></div>';

    document.title = selected.title + " | متحف المستقبل";
  };

  document.addEventListener("DOMContentLoaded", () => {
    const page = document.body.getAttribute("data-page");
    if (page === "index") renderIndex();
    if (page === "detail") renderDetail();
  });
})();
