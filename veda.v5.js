/*!
 * Veda: CtrlS website assistant, v5 (based on prototype v0.2, "Rack" character)
 * Answers only from CtrlS website pages. Every factual answer links to its source page.
 * v2: the greeting card types itself out, hides on its own and comes back every minute.
 * v3: launcher back to the reference look: rack robot in a white circle with a green ring, green outline on the pill.
 * v4: on mobile the launcher is the robot icon only, and the chat opens at 90% of the screen width instead of full screen.
 * v5: the greeting first appears 45 seconds after the visitor arrives (all devices).
 *
 * Upload to: /var/www/html/assets/js/veda.v5.js  ->  https://<assets-domain>/js/veda.v5.js
 * Load on every page (footer.php, after the site bundle):
 *   <script src="<?= $assets_url ?>/js/veda.v5.js" defer></script>
 * Change the file name (veda.v3.js …) for every update: the CDN caches /js/ files for a year.
 *
 * Optional config, set BEFORE the script tag:
 *   <script>window.VEDA_CONFIG = { contactPath: "/contact-us/" };</script>
 *
 * Analytics: pushes `veda_interaction` events to window.dataLayer (GTM/GA4). No personal data is collected.
 * Test API: window.Veda.open() / .close() / .ask("text") / .reset() / .match("text")
 */
(function () {
  "use strict";
  if (window.__vedaLoaded) { return; }
  window.__vedaLoaded = true;

  /* ------------------------------------------------------------------ *
   * Config
   * ------------------------------------------------------------------ */
  var DEF = {
    siteBase: "",                 /* e.g. "https://dev.stagingctrls.com" when Veda runs on another domain (previews) */
    contactPath: "/contact-us/",
    privacyPath: "/data-privacy-and-protection-policy/",
    logQuestionText: false,       /* send redacted question text to dataLayer (needs privacy sign-off) */
    openContactInNewTab: false,
    greeting: true,               /* show the small greeting card */
    greetingDelayMs: 45000,       /* first appearance 45 seconds after the site opens */
    greetingShowMs: 7000,         /* how long it stays after it finishes typing */
    greetingRepeatMs: 60000,      /* comes back every minute, across pages, until dismissed or Veda is opened */
    side: "right",                /* "right" or "left" */
    excludePaths: ["/deploy/"],   /* pages where Veda does not appear */
    pagePath: "",                 /* override the current path (testing only) */
    zIndex: 2147483000
  };
  var CFG = {}, k;
  for (k in DEF) { if (Object.prototype.hasOwnProperty.call(DEF, k)) { CFG[k] = DEF[k]; } }
  var USER = window.VEDA_CONFIG || {};
  for (k in USER) { if (Object.prototype.hasOwnProperty.call(USER, k)) { CFG[k] = USER[k]; } }

  var PATH = (CFG.pagePath || location.pathname || "/").toLowerCase();
  if (PATH.charAt(PATH.length - 1) !== "/") { PATH += "/"; }
  var EXCL = CFG.excludePaths && CFG.excludePaths.length ? CFG.excludePaths : [];
  for (var x = 0; x < EXCL.length; x++) { if (PATH.indexOf(String(EXCL[x]).toLowerCase()) === 0) { return; } }

  var BASE = String(CFG.siteBase || "").replace(/\/$/, "");
  var EXTERNAL = !!BASE && BASE.indexOf(location.origin) !== 0;
  function U(path) { return /^https?:/.test(path) ? path : BASE + path; }

  /* ------------------------------------------------------------------ *
   * Source pages (relative paths: the same file works on staging and live)
   * ------------------------------------------------------------------ */
  var P = {
    network: ["Our Datacenters", "/data-centers-in-india/"],
    about: ["About CtrlS", "/about/"],
    mumbai: ["Mumbai Datacenter", "/data-centers-in-india/mumbai/"],
    hyderabad: ["Hyderabad Datacenters", "/data-centers-in-india/hyderabad/"],
    chennai: ["Chennai Datacenters", "/data-centers-in-india/chennai/"],
    noida: ["Noida Datacenter", "/data-centers-in-india/noida/"],
    bangalore: ["Bengaluru Datacenter", "/data-centers-in-india/bangalore/"],
    kolkata: ["Kolkata Datacenter", "/data-centers-in-india/kolkata/"],
    edge: ["Edge Datacenters", "/edge-data-centers-india/"],
    hyperscale: ["Hyperscale Datacenters", "/data-centers-in-india/hyperscale/"],
    colo: ["Colocation Services", "/data-centers-in-india/colocation-services/"],
    aicloud: ["AI Cloud Services", "/ai-cloud/"],
    gpuaas: ["GPU as a Service", "/ai-cloud/gpu-as-a-service/"],
    gpupc: ["GPU Private Cloud", "/ai-cloud/gpu-private-cloud/"],
    managed: ["Managed Services", "/managed-services/"],
    network_svc: ["Network Services", "/network-connectivity-services/"],
    cloudconnect: ["Cloud Connect", "/network-connectivity-services/cloud-connect/"],
    esg: ["ESG Initiatives", "/about/esg-sustaiblity-initiatives/"],
    careers: ["Careers", "/about/careers/"]
  };

  /* ------------------------------------------------------------------ *
   * Answers: wording follows the website copy; figures copied as stated
   * ------------------------------------------------------------------ */
  var A = {
    welcome: {
      text: "Hi, I’m Veda, the CtrlS website assistant. I answer from the pages on this website. What brings you here?",
      chips: ["Datacenter locations", "Colocation", "AI Cloud & GPUs", "Connectivity", "Hyperscale", "Something else"]
    },
    self: {
      text: "I’m Veda, the CtrlS website assistant, not a person. I answer from the pages on this website and link you to the source. For anything specific to your requirement, I can connect you with an expert.",
      chips: ["Datacenter locations", "Colocation", "AI Cloud & GPUs"]
    },
    something_else: { text: "Sure. Type your question below and I’ll look for it on our website." },
    thanks: { text: "You’re welcome. Is there anything else I can help you find?", chips: ["Datacenter locations", "AI Cloud & GPUs", "Talk to an expert"] },

    locations: {
      text: "CtrlS has 19 AI-ready datacenters across India. The main campuses are in Mumbai, Hyderabad, Chennai, Noida, Bengaluru and Kolkata, along with a network of edge datacenters. Which city are you interested in?",
      src: ["about", "network"],
      chips: ["Mumbai", "Hyderabad", "Chennai", "Noida", "Bengaluru", "Kolkata", "Edge datacenters"]
    },
    mumbai: {
      text: "The Mumbai campus has 7 live Rated-4 datacenter buildings, expanding to 12, with 213.8 MW of IT load capacity, scalable up to 700 MW. It has 12,100 racks, expanding to 20,000, and is 23 km from Mumbai International Airport.",
      src: ["mumbai"],
      chips: ["Rack density", "Renewable power", "Other locations"]
    },
    hyderabad: {
      text: "CtrlS Hyderabad has 3 live Rated-4 datacenter buildings with 5,372 racks and 26.4 MW of IT load capacity, increasing by 1.5+ GW. It is 28 km from Rajiv Gandhi International Airport.",
      src: ["hyderabad"],
      chips: ["Rack density", "Other locations"]
    },
    chennai: {
      text: "The Chennai campus has 2 Rated-4 datacenters with 72 MW of IT load capacity and 4,752 racks, served by a 230KV GIS substation. It is 21 km from Chennai International Airport.",
      src: ["chennai"],
      chips: ["Rack density", "Other locations"]
    },
    noida: {
      text: "The Noida datacenter has 8 MW of IT load capacity and 2,000 racks. It is a LEED Platinum-certified facility, 60% powered by solar energy, and 36 km from T3 – Delhi International Airport.",
      src: ["noida"],
      chips: ["Renewable power", "Other locations"]
    },
    bangalore: {
      text: "The Bengaluru datacenter has 1,800 racks and 13 MW of IT load capacity, with 4 dedicated fiber routes. It is 52 km from Kempegowda International Airport.",
      src: ["bangalore"],
      chips: ["Other locations"]
    },
    kolkata: {
      text: "Kolkata is Eastern India’s first Rated-4 facility, with 1,137 racks and 16 MW of IT load capacity, expanding to 60 MW. It is 10 km from Netaji Subhash Chandra Bose International Airport.",
      src: ["kolkata"],
      chips: ["Other locations"]
    },
    edge: {
      text: "CtrlS edge datacenters are in Lucknow, Patna (DC1) and Bhubaneswar, with Patna DC2, Ahmedabad and Kochi listed as upcoming. They are designed for low-latency workloads, closer to your users.",
      src: ["edge"],
      chips: ["Main datacenter locations"]
    },
    density: {
      text: "CtrlS hyperscale facilities support 30 kW racks with traditional cooling, 125 kW per rack with direct liquid cooling (DLC) and 250 kW per tank with immersion cooling, with a 4,000 kg/rack load.",
      src: ["hyperscale"],
      chips: ["Hyperscale", "AI Cloud & GPUs"]
    },
    hyperscale: {
      text: "CtrlS builds 100% customised, built-to-suit hyperscale datacenters, delivered as turnkey projects. We handle the process end to end, from site acquisition and design to power provisioning and long-term operations.",
      src: ["hyperscale"],
      chips: ["Rack density"],
      handoff: "soft"
    },
    colo: {
      text: "CtrlS colocation datacenters are Rated-4 and engineered for 99.995% uptime. They include GPU-optimized zones, liquid cooling and high-density power for AI workloads.",
      src: ["colo"],
      chips: ["Datacenter locations", "Connectivity"],
      handoff: "soft"
    },
    aicloud: {
      text: "CtrlS AI Cloud has three offerings: GPU Private Cloud (dedicated GPU environments for large AI clusters and sensitive data), GPU as a Service (on-demand, consumption-based GPUs) and AI as a Service.",
      src: ["aicloud"],
      chips: ["GPU as a Service", "GPU Private Cloud"]
    },
    gpuaas: {
      text: "GPU as a Service runs on the Accelerated Computing Platform (ACP). You spin up GPU clusters on demand and pay only for what you use, with hourly, monthly or contract-based options. GPU choices include L40S, A100, H100, Gaudi and MI series.",
      src: ["gpuaas"],
      chips: ["GPU Private Cloud"],
      handoff: "soft"
    },
    gpupc: {
      text: "GPU Private Cloud gives you physically dedicated GPU clusters for sensitive, high-volume AI workloads, with data sovereignty and isolation and consistent throughput. GPU types, storage and fabrics can be tailored to your workloads.",
      src: ["gpupc"],
      chips: ["GPU as a Service"],
      handoff: "soft"
    },
    connectivity: {
      text: "CtrlS Connect provides secure, direct connections to cloud providers, network partners and internet exchanges. Services include Cloud Connect, Metro Connect, Campus Connect, IX Connect, Internet Bandwidth and Google VPP.",
      src: ["network_svc"],
      chips: ["Direct cloud connections"]
    },
    cloudconnect: {
      text: "Yes. CtrlS Cloud Connect gives you unified access to AWS, Azure, Oracle and Google Cloud through a single connection, bypassing the public internet.",
      src: ["cloudconnect"],
      chips: ["Connectivity"]
    },
    managed: {
      text: "CtrlS Managed Services are SLA-backed, 24×7 IT operations with 99.995% uptime for critical workloads. They cover Cloud Optimize, Infrastructure as a Service, Security Operations Center (SOC) and Cloud Services.",
      src: ["managed"],
      handoff: "soft"
    },
    sustainability: {
      text: "CtrlS built GreenVolt, a 100 MW solar park across 341 acres near Nagpur that powers the Mumbai DC campus with clean energy. The goal is 100% renewable energy by 2030, and the Noida datacenter is already 60% solar powered.",
      src: ["esg", "noida"]
    },
    customers: {
      text: "CtrlS is a partner to 5 of the world’s top 7 hyperscalers and 60 of the Fortune 500 enterprises, as well as 3 of the top 5 IT companies, 4 of the top 5 telcos and 6 of the 10 leading banks.",
      src: ["about"]
    },
    about: {
      text: "Since 2007, CtrlS has been building secure, scalable and sustainable digital infrastructure. Today it runs 19 AI-ready, Rated-4 datacenters across India.",
      src: ["about"],
      chips: ["Datacenter locations", "Who uses CtrlS?"]
    },
    careers: {
      text: "You’ll find information on working at CtrlS on our Careers page.",
      src: ["careers"]
    },
    competitor: {
      text: "I can only speak about CtrlS, using what’s on this website. I can tell you about our locations, capacity or services.",
      chips: ["Datacenter locations", "Rack density", "Colocation"]
    },

    /* Hand-offs */
    h_price: { text: "Pricing isn’t published on our website, because it depends on your requirement. One of our experts can share a quote.", handoff: "hard", outcome: "handoff_pricing" },
    h_requirement: { text: "That sounds like a specific requirement. The best next step is to speak with one of our experts, who can check capacity and timelines for you.", handoff: "hard", outcome: "handoff_requirement" },
    h_person: { text: "Of course. Our team can help you directly.", handoff: "hard", outcome: "handoff_person" },
    h_support: { text: "I can’t see account or ticket details. Please reach our team through the Contact Us page and they’ll help you.", handoff: "hard", outcome: "handoff_support", cta: "Contact us" },
    notcovered: { text: "I don’t see that on our website. One of our experts can answer it directly.", handoff: "hard", outcome: "not_covered" },
    /* New in v1: when the question is unclear, offer the closest topics instead of giving up straight away */
    unsure: { text: "I’m not sure I understood that. Did you mean one of these?", outcome: "unsure" }
  };

  /* Chip label -> intent */
  var CHIP = {
    "datacenter locations": "locations", "main datacenter locations": "locations", "other locations": "locations",
    "colocation": "colo", "ai cloud & gpus": "aicloud", "connectivity": "connectivity", "hyperscale": "hyperscale",
    "something else": "something_else", "mumbai": "mumbai", "hyderabad": "hyderabad", "chennai": "chennai",
    "noida": "noida", "bengaluru": "bangalore", "kolkata": "kolkata", "edge datacenters": "edge",
    "rack density": "density", "renewable power": "sustainability", "gpu as a service": "gpuaas",
    "gpu private cloud": "gpupc", "direct cloud connections": "cloudconnect", "who uses ctrls?": "customers",
    "managed services": "managed", "talk to an expert": "h_person", "about ctrls": "about"
  };
  /* Intent -> chip label (used for "did you mean" suggestions) */
  var LABEL = {
    locations: "Datacenter locations", colo: "Colocation", aicloud: "AI Cloud & GPUs", connectivity: "Connectivity",
    hyperscale: "Hyperscale", mumbai: "Mumbai", hyderabad: "Hyderabad", chennai: "Chennai", noida: "Noida",
    bangalore: "Bengaluru", kolkata: "Kolkata", edge: "Edge datacenters", density: "Rack density",
    sustainability: "Renewable power", gpuaas: "GPU as a Service", gpupc: "GPU Private Cloud",
    cloudconnect: "Direct cloud connections", customers: "Who uses CtrlS?", managed: "Managed services", about: "About CtrlS"
  };

  /* ------------------------------------------------------------------ *
   * Understanding the question
   * 1. Fix common typos against the site vocabulary ("mumabi", "colocaton").
   * 2. Ordered rules: hand-offs first, then topics; first match wins.
   * 3. Follow-ups use the last city discussed ("how many racks there?").
   * 4. If nothing matches, suggest the closest topics before handing off.
   * ------------------------------------------------------------------ */
  var VOCAB = ["mumbai", "hyderabad", "chennai", "noida", "bengaluru", "bangalore", "kolkata", "lucknow", "patna",
    "ahmedabad", "bhubaneswar", "kochi", "colocation", "hyperscale", "hyperscaler", "connectivity", "datacenter",
    "datacenters", "datacentre", "datacentres", "locations", "location", "density", "cooling", "immersion", "liquid",
    "managed", "services", "sustainability", "renewable", "solar", "carbon", "network", "bandwidth", "interconnect",
    "customers", "clients", "careers", "pricing", "price", "quote", "gpus", "nvidia", "private", "sovereign",
    "security", "uptime", "capacity", "racks", "airport", "greenvolt", "edge", "cloud", "azure", "oracle", "google"];

  /* Edit distance where swapping two neighbouring letters counts as one typo ("mumabi" -> "mumbai") */
  function dist(a, b) {
    var m = a.length, n = b.length, d = [], i, j, c;
    if (Math.abs(m - n) > 2) { return 9; }
    for (i = 0; i <= m; i++) { d[i] = [i]; }
    for (j = 0; j <= n; j++) { d[0][j] = j; }
    for (i = 1; i <= m; i++) {
      for (j = 1; j <= n; j++) {
        c = a.charAt(i - 1) === b.charAt(j - 1) ? 0 : 1;
        d[i][j] = Math.min(d[i - 1][j] + 1, d[i][j - 1] + 1, d[i - 1][j - 1] + c);
        if (i > 1 && j > 1 && a.charAt(i - 1) === b.charAt(j - 2) && a.charAt(i - 2) === b.charAt(j - 1)) {
          d[i][j] = Math.min(d[i][j], d[i - 2][j - 2] + 1);
        }
      }
    }
    return d[m][n];
  }
  /* Only words of 5+ letters; 1 typo allowed, 2 for words of 8+ letters */
  function fixTypos(t) {
    return t.replace(/[a-z]{5,}/g, function (w) {
      if (VOCAB.indexOf(w) > -1) { return w; }
      var max = w.length >= 8 ? 2 : 1, best = w, bestD = max + 1, i, dd;
      for (i = 0; i < VOCAB.length; i++) {
        dd = dist(w, VOCAB[i]);
        if (dd < bestD) { bestD = dd; best = VOCAB[i]; }
      }
      return bestD <= max ? best : w;
    });
  }

  var RULES = [
    ["h_person", /\b(talk|speak|chat)\s+(to|with)\s+(a\s+|an\s+|someone|somebody|person|human|sales|expert|team|representative|agent)|\b(real|actual)\s+(person|human)|\bcall\s+me\b|\bcall\s*back\b|\bsales\s*(team|person|rep)\b|\bcontact\s+(sales|someone|you|us)\b|\btalk to an expert\b/],
    ["h_support", /\b(ticket|outage|incident|complaint|escalat\w*|not working|is down|went down|downtime issue|existing customer|our account|billing|invoice)\b/],
    ["h_price", /\b(price|prices|pricing|cost|costs|quote|quotation|rate card|rates|how much|tariff|charges?|discount|budget|inr|rupees?|lakhs?|crores?)\b|₹|\$\s?\d/],
    ["h_requirement", /\b(visit|tour)\b.*\b(dc|datacenters?|data ?cent(er|re)s?|facility|campus)\b|\b\d+(\.\d+)?\s?(mw|kw|racks?|gpus?)\b|\b(requirement|rfp|rfq|rfi|tender|site visit|tour|proposal|poc|proof of concept|onboard)\b|\bwe (need|require|are looking for)\b/],
    ["notcovered", /\b(singapore|thailand|bangkok|malaysia|indonesia|dubai|uae|saudi|usa|united states|america|europe|uk|london|japan|australia|africa)\b/],
    ["competitor", /\b(ntt|sify|stt|st telemedia|nxtra|yotta|equinix|web werks|adani|airtel nxtra|competitor|competition)\b|\b(compare|vs\.?|versus|better than)\b.*\b(others?|them|ntt|sify|yotta|equinix|nxtra)\b/],
    ["careers", /\b(job|jobs|career|careers|hiring|vacanc\w*|openings?|internships?|resume|cv|apply for)\b/],
    ["self", /\b(who|what)\s+(are|r)\s+(you|u)\b|\bare you (a )?(bot|human|ai|real)\b|\bwho is veda\b/],
    ["thanks", /^\s*(thanks|thank you|thx|ty|great|ok|okay|cool|got it|nice|perfect)[\s!.]*$/],
    ["welcome", /^\s*(hi|hello|hey|hii+|good (morning|afternoon|evening)|namaste)[\s!.]*$/],
    ["gpuaas", /\bgpu\s*as\s*a\s*service\b|\bgpuaas\b|\b(rent|hire|lease)\w*\b.*\bgpus?\b|\bgpus?\b.*\b(hour|hourly|on[\s-]?demand|pay as)\b|\b(h100|a100|l40s|gaudi|mi300|mi series)s?\b|\bacp\b|accelerated computing/],
    ["gpupc", /\b(private (gpu|ai)? ?cloud|gpu private|dedicated gpu|sovereign\w*)\b/],
    ["density", /\b(density|per rack|kw|liquid|immersion|dlc|cooling|load per rack|floor load)\b/],
    ["hyperscale", /\b(hyperscale\w*|built[\s-]?to[\s-]?suit|bts|turnkey|powered shell)\b/],
    ["edge", /\b(edge|lucknow|patna|ahmedabad|bhubaneswar|kochi|cochin)\b/],
    ["cloudconnect", /\b(aws|amazon web services|azure|microsoft|oracle|google cloud|gcp|cloud connect|direct connect|expressroute|interconnect|multi[\s-]?cloud)\b/],
    ["managed", /\b(managed services?|managed it|soc|security operations|iaas|infrastructure as a service|cloud optimi[sz]e)\b/],
    ["sustainability", /\b(renewable|solar|green|sustainab\w*|carbon|esg|greenvolt|net[\s-]?zero|clean energy)\b/],
    ["customers", /\b(customers?|clients?|who uses|fortune|trusted by|references?|logos?)\b/],
    ["colo", /\b(colocation|colo|co-location|uptime|sla|rack space|cage|99\.99\d*%?)\b/],
    ["connectivity", /\b(network|connectivity|bandwidth|internet exchange|ix|peering|metro connect|campus connect|fiber|fibre|carrier|isps?|vpp)\b/],
    ["aicloud", /\b(gpus?|ai cloud|ai workloads?|inference|training|aiaas|ai as a service|llm|machine learning|ml)\b/],
    ["mumbai", /\b(mumbai|bombay|navi mumbai|mahape)\b/],
    ["hyderabad", /\b(hyderabad|hyd|telangana)\b/],
    ["chennai", /\b(chennai|madras|ambattur)\b/],
    ["noida", /\b(noida|delhi|ncr|gurgaon|gurugram)\b/],
    ["bangalore", /\b(bengaluru|bangalore|blr)\b/],
    ["kolkata", /\b(kolkata|calcutta|west bengal)\b/],
    ["locations", /\b(where|locations?|cities|city|how many (data ?cent(er|re)s|dcs)|presence|footprint|data ?cent(er|re)s)\b/],
    ["about", /\b(about ctrls|about you|company|founded|since when|history|who owns)\b/]
  ];
  var CITIES = ["mumbai", "hyderabad", "chennai", "noida", "bangalore", "kolkata"];
  var FOLLOW = /\b(racks?|capacity|mw|megawatts?|airport|how far|distance|how big|size|it load|buildings?|there|that one|this one|that campus|that city)\b/;

  /* Weak keyword hints, only used to build "did you mean" suggestions */
  var HINT = {
    locations: /\b(india|site|sites|state|region|near|nearest)\b/, colo: /\b(rack|racks|host|hosting|server|servers|space)\b/,
    aicloud: /\b(ai|artificial|model|models|compute)\b/, connectivity: /\b(connect|link|latency|internet)\b/,
    hyperscale: /\b(large|big|campus|build|building)\b/, density: /\b(power|heat|kw|watts?)\b/,
    sustainability: /\b(energy|environment|climate|power)\b/, managed: /\b(manage|support|operations|security|monitor)\b/,
    about: /\b(ctrls|who|company)\b/, customers: /\b(trust|partner|partners|banks?|telcos?)\b/
  };

  var ctx = { city: "" };

  function norm(q) {
    var t = (" " + String(q).toLowerCase().replace(/[’']/g, "'") + " ").replace(/\s+/g, " ");
    t = t.replace(/data\s+cent(er|re)s?/g, function (m) { return m.replace(/\s+/, ""); });
    return fixTypos(t);
  }
  function rawMatch(t) {
    for (var i = 0; i < RULES.length; i++) { if (RULES[i][1].test(t)) { return RULES[i][0]; } }
    return "";
  }
  function matchIntent(q) {
    var t = norm(q), intent = rawMatch(t);
    /* Follow-up about the city we just talked about */
    if (ctx.city && (!intent || intent === "locations" || intent === "density") && FOLLOW.test(t) && !/\bkw\b|cooling|liquid|immersion/.test(t)) {
      return ctx.city;
    }
    if (intent) { return intent; }
    return suggest(t).length ? "unsure" : "notcovered";
  }
  function suggest(t) {
    var out = [], key;
    for (key in HINT) { if (Object.prototype.hasOwnProperty.call(HINT, key) && HINT[key].test(t)) { out.push(LABEL[key]); } }
    return out.slice(0, 4);
  }

  /* Page-aware welcome: start from the topic of the page the visitor is reading */
  var PAGE_CHIPS = [
    ["/data-centers-in-india/mumbai/", ["Mumbai", "Rack density", "Renewable power", "Talk to an expert"]],
    ["/data-centers-in-india/hyderabad/", ["Hyderabad", "Rack density", "Other locations", "Talk to an expert"]],
    ["/data-centers-in-india/chennai/", ["Chennai", "Rack density", "Other locations", "Talk to an expert"]],
    ["/data-centers-in-india/noida/", ["Noida", "Renewable power", "Other locations", "Talk to an expert"]],
    ["/data-centers-in-india/bangalore/", ["Bengaluru", "Other locations", "Talk to an expert"]],
    ["/data-centers-in-india/kolkata/", ["Kolkata", "Other locations", "Talk to an expert"]],
    ["/data-centers-in-india/hyperscale/", ["Hyperscale", "Rack density", "Talk to an expert"]],
    ["/data-centers-in-india/colocation-services/", ["Colocation", "Datacenter locations", "Connectivity", "Talk to an expert"]],
    ["/data-centers-in-india/", ["Datacenter locations", "Colocation", "Hyperscale", "Rack density"]],
    ["/edge-data-centers-india/", ["Edge datacenters", "Main datacenter locations", "Talk to an expert"]],
    ["/ai-cloud/", ["AI Cloud & GPUs", "GPU as a Service", "GPU Private Cloud", "Rack density"]],
    ["/network-connectivity-services/", ["Connectivity", "Direct cloud connections", "Datacenter locations"]],
    ["/managed-services/", ["Managed services", "Colocation", "Talk to an expert"]],
    ["/about/", ["About CtrlS", "Who uses CtrlS?", "Renewable power", "Datacenter locations"]]
  ];
  function pageChips() {
    for (var i = 0; i < PAGE_CHIPS.length; i++) { if (PATH.indexOf(PAGE_CHIPS[i][0]) === 0) { return PAGE_CHIPS[i][1]; } }
    return A.welcome.chips;
  }

  /* ------------------------------------------------------------------ *
   * Analytics (dataLayer): no personal data
   * ------------------------------------------------------------------ */
  function redact(s) {
    return String(s)
      .replace(/[^\s@]+@[^\s@]+\.[^\s@]+/g, "[email]")
      .replace(/\+?\d[\d\s-]{7,}\d/g, "[number]")
      .slice(0, 200);
  }
  function track(action, intent, extra) {
    try {
      window.dataLayer = window.dataLayer || [];
      var ev = {
        event: "veda_interaction",
        veda_action: action, /* open | close | question | chip | source_click | handoff_click | restart | greet_show | greet_dismiss */
        veda_intent: intent || "",
        veda_outcome: !intent ? "" : (A[intent] && A[intent].outcome) || "answered",
        veda_page: location.pathname
      };
      if (extra) { for (var e in extra) { if (Object.prototype.hasOwnProperty.call(extra, e)) { ev[e] = extra[e]; } } }
      window.dataLayer.push(ev);
    } catch (err) { /* analytics must never break the page */ }
  }

  /* ------------------------------------------------------------------ *
   * UI (inside a Shadow DOM, so site CSS cannot change it and it cannot change the site)
   * ------------------------------------------------------------------ */
  var SIDE = CFG.side === "left" ? "left" : "right";
  var CSS = [
    ":host{all:initial}",
    "*{box-sizing:border-box;margin:0}",
    /* Website brand: Helvetica, CtrlS greens and greys */
    ".v{--fg:#46B946;--em:#004641;--oc:#026873;--g1:#EBF0F0;--g2:#D2D9D9;--g5:#535A5A;--g6:#3F4646;font-family:HelveticaRegular,'Helvetica Neue',Helvetica,Arial,sans-serif;color:#000;font-size:15px;line-height:1.5;-webkit-font-smoothing:antialiased}",
    ".h{font-family:HelveticaBold,'Helvetica Neue',Helvetica,Arial,sans-serif;font-weight:700}",
    "button{font:inherit;cursor:pointer}",
    /* Closed state: a solid pill with a line-icon robot */
    ".launch{position:fixed;" + SIDE + ":24px;bottom:24px;display:flex;align-items:center;gap:12px;background:var(--em);color:#fff;border:0;border-radius:999px;padding:6px 22px 6px 6px;box-shadow:0 8px 24px rgba(0,70,65,.35);outline:2px solid #46B946;outline-offset:-2px;font-size:16px;font-weight:700;letter-spacing:.2px;transition:transform .2s ease,background .2s}",
    ".launch:hover{transform:translateY(-2px);background:#00594f}",
    ".launch .dot{position:absolute;top:6px;left:46px;width:11px;height:11px;border-radius:50%;background:#E5484D;border:2px solid var(--em);display:none}",
    ".launch.unread .dot{display:block}",
    ".launch:focus-visible,.x:focus-visible,.chip:focus-visible,.send:focus-visible,.cta:focus-visible,.src:focus-visible,.lk:focus-visible,.gx:focus-visible,textarea:focus-visible{outline:3px solid var(--fg);outline-offset:2px}",
    ".av{width:40px;height:40px;border-radius:50%;background:#fff;display:grid;place-items:center;flex:none;overflow:hidden}",
    ".lav{width:52px;height:52px;border-radius:50%;background:#fff;display:grid;place-items:center;flex:none;box-shadow:inset 0 0 0 2px #46B946}",
    ".lav .rk{animation:bob 3s ease-in-out infinite}",
    "@keyframes bob{0%,100%{transform:translateY(1px)}50%{transform:translateY(-3px)}}",
    ".rk .eye{animation:blink 4.5s infinite;transform-box:fill-box;transform-origin:center}",
    "@keyframes blink{0%,93%,100%{transform:scaleY(1)}96%{transform:scaleY(.15)}}",
    ".rk .led{animation:led 1.6s infinite}.rk .led2{animation:led 1.1s infinite}.rk .led3{animation:led 1.1s .55s infinite}",
    "@keyframes led{0%,100%{opacity:1}50%{opacity:.2}}",
    ".think .led,.think .led2,.think .led3{animation-duration:.35s}",
    ".think .eye{animation:look 1.2s ease-in-out infinite}",
    "@keyframes look{0%,100%{transform:translateX(-1.5px)}50%{transform:translateX(1.5px)}}",
    ".row{display:flex;gap:8px;align-items:flex-end;align-self:flex-start;max-width:94%}",
    ".row .m{max-width:none}",
    ".mini{width:30px;height:30px;border-radius:50%;background:var(--g1);display:grid;place-items:center;flex:none;margin-bottom:2px}",
    ".new{animation:pop .3s ease-out}",
    /* Greeting card: frosted white, small corner pointing at the launcher */
    ".greet{position:fixed;" + SIDE + ":24px;bottom:94px;width:280px;max-width:calc(100vw - 32px);padding:14px 14px 14px 16px;border-radius:" + (SIDE === "right" ? "20px 20px 6px 20px" : "20px 20px 20px 6px") + ";background:rgba(255,255,255,.88);-webkit-backdrop-filter:saturate(180%) blur(20px);backdrop-filter:saturate(180%) blur(20px);box-shadow:0 0 0 .5px rgba(0,0,0,.08),0 12px 32px rgba(0,0,0,.12);display:none;gap:12px;align-items:flex-start;cursor:pointer;animation:pop .35s ease-out}",
    ".greet.show{display:flex}.open .greet{display:none}",
    ".greet.hide{animation:out .45s ease-in forwards}",
    "@keyframes out{to{opacity:0;transform:translateY(6px)}}",
    ".greet .gt{flex:1;display:flex;flex-direction:column;gap:3px}",
    ".greet .gh{font-size:15px;line-height:1.3;color:#000}",
    ".greet .gs{font-size:14px;line-height:1.4;color:var(--g6)}",
    /* Typed text sits over an invisible copy of the full text, so the card keeps its size while typing */
    ".ln{position:relative;display:block}.gho{visibility:hidden}.ty{position:absolute;left:0;top:0;right:0}",
    ".car{display:inline-block;width:1.5px;height:1em;margin-left:2px;vertical-align:-2px;background:var(--em);animation:car .8s steps(1) infinite}",
    "@keyframes car{50%{opacity:0}}",
    ".sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}",
    ".gx{width:24px;height:24px;border:0;border-radius:50%;padding:0;background:var(--g1);color:var(--g5);display:grid;place-items:center;flex:none;transition:background .15s,color .15s}",
    ".gx:hover{background:var(--g2);color:#000}",
    "@keyframes pop{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}",
    ".panel{position:fixed;" + SIDE + ":24px;bottom:24px;width:390px;max-width:calc(100vw - 32px);height:600px;max-height:calc(100vh - 48px);background:#fff;border-radius:14px;box-shadow:0 18px 50px rgba(0,0,0,.25);display:none;flex-direction:column;overflow:hidden}",
    ".open .panel{display:flex}.open .launch{display:none}",
    ".top{background:linear-gradient(120deg,var(--em) 0%,var(--oc) 100%);color:#fff;padding:14px 10px 14px 16px;display:flex;align-items:center;gap:12px}",
    ".top .t{flex:1;min-width:0}.top .n{font-size:20px;line-height:1.1}.top .s{font-size:12.5px;opacity:.85}",
    /* Header buttons: soft square tiles on the green */
    ".x{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.16);color:#fff;width:32px;height:32px;border-radius:50%;display:grid;place-items:center;padding:0;flex:none;transition:background .2s,border-color .2s}",
    ".x + .x{margin-left:-4px}",
    ".x:hover{background:rgba(255,255,255,.22);border-color:rgba(255,255,255,.3)}",
    ".log{flex:1;overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:12px;background:#fff}",
    ".m{max-width:88%;padding:10px 13px;border-radius:12px;white-space:pre-wrap;word-wrap:break-word}",
    ".bot{background:var(--g1);color:#000;border-top-left-radius:4px;align-self:flex-start}",
    ".me{background:var(--em);color:#fff;border-top-right-radius:4px;align-self:flex-end}",
    ".srcs{display:flex;flex-direction:column;align-items:flex-start;gap:4px;margin-top:8px;white-space:normal}",
    ".src{display:inline-flex;align-items:center;gap:8px;border:0;padding:0;background:none;color:var(--oc);font-size:13.5px;text-align:left}",
    ".src svg{fill:currentColor;transition:transform .2s}.src:hover{color:var(--em)}.src:hover svg{transform:translateX(3px)}",
    /* Buttons: the website's square buttons with the site arrow */
    ".cta{display:inline-flex;align-items:center;gap:8px;margin-top:12px;background:var(--fg);color:#fff;border:0;border-radius:0;font-size:13px;line-height:1;padding:10px 14px 8px;transition:background .3s}",
    ".cta svg{fill:#fff;transition:transform .2s}.cta:hover{background:var(--em)}.cta:hover svg{transform:translateX(3px)}",
    ".cta.soft{background:transparent;color:#000;box-shadow:inset 0 0 0 1px #000}.cta.soft svg{fill:#000}",
    ".cta.soft:hover{background:transparent;color:var(--fg);box-shadow:inset 0 0 0 1px var(--fg)}.cta.soft:hover svg{fill:var(--fg)}",
    ".chips{display:flex;flex-wrap:wrap;gap:6px;align-self:flex-start;max-width:100%;margin-left:38px}",
    ".chip{background:#fff;border:1px solid #000;color:#000;border-radius:999px;padding:7px 14px 6px;font-size:13.5px;transition:border-color .3s,color .3s}",
    ".chip:hover{border-color:var(--fg);color:var(--fg)}",
    ".typing{background:var(--g1);border-radius:12px;padding:12px 14px;display:flex;gap:4px}",
    ".typing i{width:6px;height:6px;border-radius:50%;background:var(--g5);animation:b 1s infinite}",
    ".typing i:nth-child(2){animation-delay:.15s}.typing i:nth-child(3){animation-delay:.3s}",
    "@keyframes b{0%,60%,100%{opacity:.3}30%{opacity:1}}",
    ".in{border-top:1px solid var(--g2);padding:10px 10px 6px;display:flex;gap:8px;align-items:flex-end}",
    "textarea{flex:1;resize:none;border:1px solid var(--g2);border-radius:20px;padding:9px 16px;font:inherit;font-size:15px;line-height:1.4;max-height:96px;min-height:40px;color:#000;transition:border-color .2s}",
    "textarea::placeholder{color:var(--g5)}textarea:focus{outline:none;border-color:var(--em)}",
    ".send{background:var(--fg);border:0;border-radius:50%;width:40px;height:40px;display:grid;place-items:center;flex:none;transition:background .3s}",
    ".send svg{fill:#fff}.send:hover:not(:disabled){background:var(--em)}",
    ".send:disabled{opacity:.4;cursor:default}",
    ".foot{font-size:11.5px;color:var(--g5);padding:0 14px 10px}",
    ".lk{border:0;padding:0;background:none;font-size:11.5px;color:var(--g5);text-decoration:underline}.lk:hover{color:#000}",
    "@media (max-width:767px){.panel{" + SIDE + ":5vw;bottom:16px;width:90vw;max-width:90vw;height:600px;max-height:calc(100vh - 32px);border-radius:14px}.launch{" + SIDE + ":16px;bottom:16px;padding:6px;gap:0}.launch .ltx{display:none}textarea:placeholder-shown{overflow:hidden}textarea::placeholder{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.greet{" + SIDE + ":16px;bottom:90px}}",
    "@media (prefers-reduced-motion:reduce){.typing i,.rk *,.lav .rk,.greet,.greet.hide,.car,.new{animation:none!important}.launch,.cta svg,.src svg{transition:none}}"
  ].join("");

  /* Veda's character: "Rack", a friendly server cabinet with LED eyes (original artwork, not the CtrlS logo) */
  function RACK(w, extra) {
    return '<svg class="rk ' + (extra || "") + '" width="' + w + '" height="' + Math.round(w * 1.25) + '" viewBox="0 0 64 80" aria-hidden="true">' +
      '<line x1="32" y1="6" x2="32" y2="13" stroke="#004641" stroke-width="2.5" stroke-linecap="round"/>' +
      '<circle class="led" cx="32" cy="5" r="4" fill="#46B946"/>' +
      '<rect x="8" y="12" width="48" height="64" rx="9" fill="#004641"/>' +
      '<rect x="8" y="12" width="7" height="64" rx="3" fill="#0B5A54"/>' +
      '<rect x="15" y="18" width="35" height="24" rx="5" fill="#0B2E2B"/>' +
      '<rect class="eye" x="23" y="24" width="6" height="9" rx="3" fill="#46B946"/>' +
      '<rect class="eye" x="36" y="24" width="6" height="9" rx="3" fill="#46B946"/>' +
      '<path d="M27 37 Q32.5 41 38 37" stroke="#5BC791" stroke-width="2" fill="none" stroke-linecap="round"/>' +
      '<rect x="15" y="47" width="35" height="6" rx="2" fill="#026873"/>' +
      '<rect x="15" y="56" width="35" height="6" rx="2" fill="#026873"/>' +
      '<rect x="15" y="65" width="35" height="6" rx="2" fill="#026873"/>' +
      '<circle class="led2" cx="45" cy="50" r="1.6" fill="#46B946"/>' +
      '<circle cx="45" cy="59" r="1.6" fill="#5BC791"/>' +
      '<circle class="led3" cx="45" cy="68" r="1.6" fill="#46B946"/>' +
      '<rect x="15" y="76" width="9" height="3" rx="1.5" fill="#0B2E2B"/><rect x="41" y="76" width="9" height="3" rx="1.5" fill="#0B2E2B"/>' +
      "</svg>";
  }

  /* The CtrlS site arrow (same path as the website buttons) */
  var ARROW = '<svg width="20" height="8" viewBox="0 0 32.6 13.1" aria-hidden="true"><path d="M32.6 13.1H0v-2h28.4l-7.7-9.9L22.3 0l10.3 13.1Z"/></svg>';
  var SEND = '<svg width="22" height="9" viewBox="0 0 32.6 13.1" aria-hidden="true"><path d="M32.6 13.1H0v-2h28.4l-7.7-9.9L22.3 0l10.3 13.1Z"/></svg>';
  /* Launcher icon: a simple line robot, white on the green pill */
  var BOT = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="6" width="14" height="15" rx="3"/><path d="M12 6V3"/><path d="M9 11h.01M15 11h.01"/><path d="M9.5 14.5c1.4 1 3.6 1 5 0"/><path d="M8 18h8"/></svg>';
  var XS = '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';
  var CLOSE = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';
  var RESTART = '<svg width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12a8 8 0 1 0 2.4-5.7M4 4v5h5" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>';

  /* Links are buttons that navigate on click, so the browser shows no URL at the bottom of the screen on hover */
  function go(path, newTab) {
    var url = U(path);
    if (newTab || EXTERNAL) { window.open(url, "_blank", "noopener"); }
    else { window.location.href = url; }
  }

  var host, root, wrap, log, ta, sendBtn, greet, launch, panel, busy = false, quiet = false;
  var STORE = "veda_session_v1";
  var state = { open: false, msgs: [], city: "" };

  function save() {
    try { sessionStorage.setItem(STORE, JSON.stringify({ open: state.open, msgs: state.msgs.slice(-40), city: ctx.city })); } catch (e) { /* private mode */ }
  }
  function load() {
    try {
      var s = JSON.parse(sessionStorage.getItem(STORE) || "null");
      if (s && s.msgs) { state = s; ctx.city = s.city || ""; }
    } catch (e) { /* ignore */ }
  }

  function el(tag, cls, html) {
    var e = document.createElement(tag);
    if (cls) { e.className = cls; }
    if (html != null) { e.innerHTML = html; }
    return e;
  }
  function esc(s) {
    return String(s).replace(/[&<>"]/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]; });
  }

  function build() {
    host = document.createElement("div");
    host.id = "ctrls-veda";
    host.style.cssText = "position:relative;z-index:" + CFG.zIndex;
    document.body.appendChild(host);
    root = host.attachShadow ? host.attachShadow({ mode: "open" }) : host;
    var style = el("style"); style.textContent = CSS; root.appendChild(style);

    wrap = el("div", "v");
    launch = el("button", "launch h", '<span class="lav">' + RACK(35) + '</span><span class="dot"></span><span class="ltx">Ask Veda</span>');
    launch.type = "button";
    launch.setAttribute("aria-label", "Open Veda, the CtrlS website assistant");
    launch.setAttribute("aria-expanded", "false");
    launch.onclick = function () { setOpen(true); };

    panel = el("div", "panel");
    panel.setAttribute("role", "dialog");
    panel.setAttribute("aria-label", "Veda, CtrlS website assistant");
    var top = el("div", "top",
      '<span class="av">' + RACK(24) + '</span><div class="t"><div class="n h">Veda</div><div class="s">CtrlS website assistant</div></div>');
    var rs = el("button", "x", RESTART);
    rs.type = "button";
    rs.setAttribute("aria-label", "Start a new conversation");
    rs.title = "Start over";
    rs.onclick = function () { restart(); };
    var x = el("button", "x", CLOSE);
    x.type = "button";
    x.setAttribute("aria-label", "Close Veda");
    x.onclick = function () { setOpen(false); };
    top.appendChild(rs); top.appendChild(x);

    log = el("div", "log");
    log.setAttribute("aria-live", "polite");

    var inp = el("div", "in");
    ta = el("textarea");
    ta.rows = 1;
    ta.placeholder = "Ask about locations, capacity, services…";
    ta.setAttribute("aria-label", "Type your question");
    ta.maxLength = 300;
    sendBtn = el("button", "send", SEND);
    sendBtn.type = "button";
    sendBtn.setAttribute("aria-label", "Send");
    sendBtn.disabled = true;
    ta.oninput = function () {
      sendBtn.disabled = !ta.value.replace(/\s/g, "");
      ta.style.height = "auto"; ta.style.height = Math.min(ta.scrollHeight, 96) + "px";
    };
    ta.onkeydown = function (e) {
      if (e.key === "Enter" && !e.shiftKey) { e.preventDefault(); submit(); }
    };
    sendBtn.onclick = submit;
    inp.appendChild(ta); inp.appendChild(sendBtn);

    var foot = el("div", "foot", "Veda answers only from this website and may not cover everything. ");
    var pp = el("button", "lk", "Privacy Policy");
    pp.type = "button";
    pp.onclick = function () { go(CFG.privacyPath); };
    foot.appendChild(pp);

    panel.appendChild(top); panel.appendChild(log); panel.appendChild(inp); panel.appendChild(foot);
    greet = el("div", "greet",
      '<span class="sr">' + esc(G_HEAD) + " " + esc(G_TEXT) + "</span>" +
      '<div class="gt" aria-hidden="true"><div class="gh h ln"><span class="gho">' + esc(G_HEAD) + '</span><span class="ty"></span></div>' +
      '<div class="gs ln"><span class="gho">' + esc(G_TEXT) + '</span><span class="ty"></span></div></div>');
    greet.setAttribute("role", "status");
    var gx = el("button", "gx", XS);
    gx.type = "button";
    gx.setAttribute("aria-label", "Dismiss");
    gx.onclick = function (e) { e.stopPropagation(); greetOff(); hideGreet(true); track("greet_dismiss"); };
    greet.appendChild(gx);
    greet.onclick = function () { setOpen(true); };
    /* Keep it on screen while the visitor is reading it with the mouse over it */
    greet.onmouseenter = function () { clearTimeout(gHide); };
    greet.onmouseleave = function () { if (gTyped && greet.classList.contains("show")) { hideLater(); } };
    wrap.appendChild(greet); wrap.appendChild(launch); wrap.appendChild(panel);
    root.appendChild(wrap);

    /* Escape closes; Tab stays inside the open panel */
    wrap.addEventListener("keydown", function (e) {
      if (!state.open) { return; }
      if (e.key === "Escape") { setOpen(false); return; }
      if (e.key === "Tab") {
        var f = panel.querySelectorAll("button:not([disabled]),textarea");
        if (!f.length) { return; }
        var first = f[0], last = f[f.length - 1], act = root.activeElement || document.activeElement;
        if (e.shiftKey && act === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && act === last) { e.preventDefault(); first.focus(); }
      }
    });
  }

  function setOpen(o) {
    state.open = o;
    wrap.classList.toggle("open", o);
    launch.setAttribute("aria-expanded", o ? "true" : "false");
    if (o) {
      launch.classList.remove("unread");
      /* Once the visitor has opened Veda, the greeting has done its job */
      if (greet) { greetOff(); hideGreet(true); }
      if (!state.msgs.length) { respond("welcome", true); }
      setTimeout(function () { ta.focus(); }, 60);
      track("open");
    } else {
      track("close");
      launch.focus();
    }
    save();
  }

  function restart() {
    state.msgs = []; ctx.city = ""; busy = false;
    track("restart");
    respond("welcome", true);
    ta.focus();
  }

  function scroll() { log.scrollTop = log.scrollHeight; }

  function chipsFor(m) {
    if (m.intent === "welcome") { return pageChips(); }
    if (m.intent === "unsure") { return (m.sugg || []).concat(["Talk to an expert"]); }
    return A[m.intent] && A[m.intent].chips;
  }

  function chipRow(labels) {
    var ch = el("div", "chips" + (quiet ? "" : " new"));
    labels.forEach(function (label) {
      var btn = el("button", "chip", esc(label));
      btn.type = "button";
      btn.onclick = function () { ask(label, CHIP[label.toLowerCase()]); };
      ch.appendChild(btn);
    });
    return ch;
  }

  function renderMsg(m, idx) {
    var anim = m.last && !quiet ? " new" : "";
    if (m.who === "me") {
      log.appendChild(el("div", "m me" + anim, esc(m.text)));
      return;
    }
    var a = A[m.intent];
    if (!a) { return; }
    var b = el("div", "m bot");
    b.appendChild(document.createTextNode(a.text));
    if (a.src && a.src.length) {
      var s = el("div", "srcs");
      a.src.forEach(function (key) {
        var p = P[key];
        var link = el("button", "src h", esc(p[0]) + " " + ARROW);
        link.type = "button";
        link.onclick = function () { track("source_click", m.intent, { veda_source: p[1] }); go(p[1]); };
        s.appendChild(link);
      });
      b.appendChild(s);
    }
    if (a.handoff) {
      var c = el("button", "cta h" + (a.handoff === "soft" ? " soft" : ""), esc(a.cta || "Talk to an expert") + " " + ARROW);
      c.type = "button";
      c.onclick = function () { track("handoff_click", m.intent); go(CFG.contactPath, CFG.openContactInNewTab); };
      b.appendChild(el("br"));
      b.appendChild(c);
    }
    var row = el("div", "row" + anim);
    row.appendChild(el("span", "mini", RACK(18)));
    row.appendChild(b);
    log.appendChild(row);
    var chips = m.last && chipsFor(m);
    if (chips && chips.length) { log.appendChild(chipRow(chips)); }
  }

  function renderAll(keepScroll) {
    var y = log.scrollTop;
    log.innerHTML = "";
    state.msgs.forEach(function (m, i) { m.last = i === state.msgs.length - 1; renderMsg(m, i); });
    if (keepScroll) { log.scrollTop = y; } else { scroll(); }
  }

  function respond(intent, instant, sugg) {
    var go = function () {
      var msg = { who: "bot", intent: intent };
      if (sugg && sugg.length) { msg.sugg = sugg; }
      if (CITIES.indexOf(intent) > -1) { ctx.city = intent; }
      state.msgs.push(msg);
      renderAll(); save(); busy = false;
    };
    if (instant) { return go(); }
    busy = true;
    var t = el("div", "row new");
    t.appendChild(el("span", "mini", RACK(18, "think")));
    t.appendChild(el("div", "typing", "<i></i><i></i><i></i>"));
    t.setAttribute("aria-label", "Veda is typing");
    log.appendChild(t); scroll();
    /* Longer answers "type" a little longer; capped so it never feels slow */
    var len = (A[intent] && A[intent].text.length) || 80;
    setTimeout(go, Math.min(1400, 450 + len * 3));
  }

  function ask(text, forcedIntent) {
    if (busy) { return; }
    var intent = forcedIntent || matchIntent(text);
    var sugg = intent === "unsure" ? suggest(norm(text)) : null;
    state.msgs.push({ who: "me", text: text });
    renderAll();
    track(forcedIntent ? "chip" : "question", intent, CFG.logQuestionText && !forcedIntent ? { veda_question: redact(text) } : null);
    respond(intent, false, sugg);
    if (!state.open) { launch.classList.add("unread"); }
  }

  function submit() {
    var q = ta.value.replace(/^\s+|\s+$/g, "");
    if (!q || busy) { return; }
    ta.value = ""; ta.style.height = "auto"; sendBtn.disabled = true;
    ask(q);
  }

  /* ------------------------------------------------------------------ *
   * Greeting card: types itself out, stays a few seconds, fades away, and comes back every minute.
   * The last time it was shown is kept for the visit (sessionStorage), so moving to another page
   * or scrolling does not bring it back early. It stops once the visitor dismisses it or opens Veda.
   * ------------------------------------------------------------------ */
  var G_HEAD = "Hi, I’m Veda.";
  var G_TEXT = "Need a datacenter, AI cloud or connectivity answer? Ask me.";
  var G_AT = "veda_greet_at", G_OFF = "veda_greet_off";
  var gTimer = 0, gTyping = 0, gHide = 0, gTyped = false;
  var REDUCE = !!(window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches);

  function sget(key) { try { return sessionStorage.getItem(key); } catch (e) { return null; } }
  function sset(key, v) { try { sessionStorage.setItem(key, v); } catch (e) { /* private mode */ } }
  function greetOff() { sset(G_OFF, "1"); clearTimeout(gTimer); }

  function scheduleGreet(first) {
    clearTimeout(gTimer);
    if (CFG.greeting === false || sget(G_OFF) === "1" || state.open) { return; }
    var last = +sget(G_AT) || 0;
    var wait = last ? Math.max(0, last + CFG.greetingRepeatMs - Date.now()) : CFG.greetingDelayMs;
    /* On a new page, give the visitor a moment before it appears */
    if (first && last && wait < 2500) { wait = 2500; }
    gTimer = setTimeout(showGreet, wait);
  }

  function hideLater() {
    clearTimeout(gHide);
    gHide = setTimeout(function () { hideGreet(false); }, CFG.greetingShowMs);
  }

  function showGreet() {
    clearTimeout(gTimer);
    if (state.open || sget(G_OFF) === "1") { return; }
    /* Tab in the background: try again when it is likely in view */
    if (document.hidden) { gTimer = setTimeout(showGreet, 5000); return; }
    sset(G_AT, String(Date.now()));
    clearTimeout(gHide); clearInterval(gTyping);
    var ty = greet.querySelectorAll(".ty");
    ty[0].textContent = ""; ty[1].textContent = "";
    greet.classList.remove("hide"); greet.classList.add("show");
    gTyped = false;
    track("greet_show");
    if (REDUCE) { ty[0].textContent = G_HEAD; ty[1].textContent = G_TEXT; gTyped = true; hideLater(); return; }
    var parts = [[ty[0], G_HEAD], [ty[1], G_TEXT]], p = 0, i = 0, pause = 0, car = el("span", "car");
    gTyping = setInterval(function () {
      if (pause > 0) { pause--; return; }
      var t = parts[p];
      i++;
      t[0].textContent = t[1].slice(0, i);
      t[0].appendChild(car);
      if (i < t[1].length) { return; }
      p++; i = 0; pause = 8;
      if (p < parts.length) { return; }
      clearInterval(gTyping);
      gTyped = true;
      setTimeout(function () { if (car.parentNode) { car.parentNode.removeChild(car); } }, 1800);
      hideLater();
    }, 34);
  }

  function hideGreet(now) {
    clearTimeout(gHide); clearInterval(gTyping);
    if (greet.classList.contains("show")) {
      if (now || REDUCE) { greet.classList.remove("show"); greet.classList.remove("hide"); }
      else {
        greet.classList.add("hide");
        setTimeout(function () { if (greet.classList.contains("hide")) { greet.classList.remove("show"); greet.classList.remove("hide"); } }, 450);
      }
    }
    /* The next one comes a full minute after this one leaves */
    if (!now) { sset(G_AT, String(Date.now())); scheduleGreet(false); }
  }

  function init() {
    if (!document.body) { return; }
    load();
    build();
    renderAll();
    if (state.open) { wrap.classList.add("open"); launch.setAttribute("aria-expanded", "true"); }
    scheduleGreet(true);
    /* Small API for testing and GTM triggers */
    window.Veda = {
      open: function () { setOpen(true); },
      close: function () { setOpen(false); },
      ask: function (q) { if (!state.open) { setOpen(true); } ask(q); },
      reset: function () { restart(); },
      match: function (q) { return matchIntent(q); },
      greet: function () { showGreet(); },
      version: "5"
    };
  }

  if (document.readyState === "loading") { document.addEventListener("DOMContentLoaded", init); }
  else { init(); }
})();
