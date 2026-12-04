const stage = document.getElementById("stage"),
  toggle = document.getElementById("toggle"),
  restart = document.getElementById("restart");
toggle.addEventListener("click", () => {
  stage.classList.toggle("paused");
  toggle.textContent = stage.classList.contains("paused") ? "Play" : "Pause";
});
restart.addEventListener("click", () => {
  stage.classList.remove("paused", "replay");
  toggle.textContent = "Pause";
  void stage.offsetWidth;
  stage.classList.add("replay");
  setTimeout(() => stage.classList.remove("replay"), 50);
});
// Count once per session
fetch("count_once.php");

// Update the display only if the page includes a visitor-count element.
const visitorCounter = document.getElementById("visitor-count");
if (visitorCounter) {
  function updateCounter() {
    fetch("get_count.php")
      .then((res) => res.text())
      .then((data) => {
        visitorCounter.textContent = data;
      });
  }
  updateCounter();
  setInterval(updateCounter, 60000);
}

const tabs = [...document.querySelectorAll(".about-tab")];
const panels = [...document.querySelectorAll(".tab-panel")];
function activateTab(tab, moveFocus = false) {
  tabs.forEach((item) => {
    const active = item === tab;
    item.setAttribute("aria-selected", active);
    item.tabIndex = active ? 0 : -1;
    item.classList.toggle("bg-teal-700", active);
    item.classList.toggle("text-white", active);
    item.classList.toggle("border-teal-700", active);
    item.classList.toggle("shadow-lg", active);
    item.classList.toggle("bg-white/70", !active);
    item.classList.toggle("text-slate-600", !active);
    item.classList.toggle("border-slate-200", !active);
  });
  panels.forEach((panel) => {
    panel.hidden = panel.id !== tab.getAttribute("aria-controls");
  });
  if (moveFocus) tab.focus();
}
tabs.forEach((tab, index) => {
  tab.addEventListener("click", () => activateTab(tab));
  tab.addEventListener("keydown", (event) => {
    let next = index;
    if (event.key === "ArrowDown" || event.key === "ArrowRight")
      next = (index + 1) % tabs.length;
    else if (event.key === "ArrowUp" || event.key === "ArrowLeft")
      next = (index - 1 + tabs.length) % tabs.length;
    else if (event.key === "Home") next = 0;
    else if (event.key === "End") next = tabs.length - 1;
    else return;
    event.preventDefault();
    activateTab(tabs[next], true);
  });
});
const cards = [...document.querySelectorAll(".value-card")];
if (
  matchMedia("(pointer:fine)").matches &&
  !matchMedia("(prefers-reduced-motion: reduce)").matches
) {
  cards.forEach((card) => {
    card.addEventListener("pointermove", (event) => {
      const r = card.getBoundingClientRect(),
        x = (event.clientX - r.left) / r.width,
        y = (event.clientY - r.top) / r.height;
      card.style.transform = `perspective(900px) rotateX(${(0.5 - y) * 7}deg) rotateY(${(x - 0.5) * 8}deg) translateY(-4px)`;
    });
    card.addEventListener(
      "pointerleave",
      () =>
        (card.style.transform =
          "perspective(900px) rotateX(0) rotateY(0) translateY(0)"),
    );
  });
}
const services = [
  {
    title: "General Administrative Services",
    group: "operations",
    tone: "teal",
    icon: '<path d="M8 12h8m-8 4h8m-8 4h5M7 4h7l5 5v11a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><path d="M14 4v5h5"/>',
    items: [
      "Email management and inbox organization",
      "Calendar management and scheduling",
      "Data entry and database management",
      "Document preparation and formatting",
      "Travel arrangements and itinerary planning",
    ],
  },
  {
    title: "Customer Support",
    group: "customer",
    tone: "indigo",
    icon: '<path d="M4 13v-2a8 8 0 0 1 16 0v2"/><path d="M4 13h3v6H6a2 2 0 0 1-2-2v-4zm16 0h-3v6h1a2 2 0 0 0 2-2v-4zM17 19a5 5 0 0 1-5 3h-2"/>',
    items: [
      "Responding to emails and inquiries",
      "Live chat support",
      "Managing customer complaints and feedback",
      "Handling phone support (if applicable)",
    ],
  },
  {
    title: "Social Media Management",
    group: "marketing",
    tone: "rose",
    icon: '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.7 10.7 6.6-4.4m-6.6 7 6.6 4.4"/>',
    items: [
      "Content creation and scheduling",
      "Social media engagement and community management",
      "Analytics and performance tracking",
      "Profile setup and optimization",
    ],
  },
  {
    title: "Content & Marketing Support",
    group: "marketing",
    tone: "amber",
    icon: '<path d="m14 4 6 6M5 19l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L5 19z"/><path d="M4 22h16"/>',
    items: [
      "Blog writing and article creation",
      "Graphic design for social media posts",
      "Email marketing campaigns",
      "SEO research and keyword optimization",
      "Basic website updates",
    ],
  },
  {
    title: "E-commerce Support",
    group: "operations",
    tone: "sky",
    icon: '<path d="M5 8h14l1 13H4L5 8zM9 9V6a3 3 0 0 1 6 0v3"/><path d="M9 13v.01M15 13v.01"/>',
    items: [
      "Product listing and description writing",
      "Order processing and fulfillment coordination",
      "Inventory management",
      "Customer service for online stores",
      "Marketplace management (Amazon, Shopify, etc.)",
    ],
  },
  {
    title: "Personal Assistance",
    group: "personal",
    tone: "violet",
    icon: '<circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0M19 8h3m-1.5-1.5v3"/>',
    items: [
      "Appointment setting and reminders",
      "Online research (e.g., vendors, pricing, competitors)",
      "Personal travel planning",
      "Event planning and coordination",
    ],
  },
  {
    title: "Real Estate Virtual Assistants",
    group: "real-estate",
    tone: "emerald",
    icon: '<path d="m3 11 9-8 9 8v9a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1v-9z"/><path d="M8 11h.01M16 11h.01"/>',
    items: [
      "MLS Listing Management",
      "Lead Generation & Follow-ups",
      "Appointment Scheduling",
      "Client Communication",
      "Social Media for Realtors",
      "Property Research",
    ],
  },
  {
    title: "Specialized Services",
    group: "operations",
    tone: "fuchsia",
    icon: '<path d="M5 4h14v16H5zM8 8h8m-8 4h8m-8 4h5"/><path d="M9 2v4m6-4v4"/>',
    items: [
      "Bookkeeping and invoicing",
      "CRM management",
      "Lead generation and prospecting",
      "Recruitment and HR assistance",
      "Project management",
    ],
  },
];
const tone = {
  teal: [
    "bg-teal-100",
    "text-teal-700",
    "from-teal-400 to-cyan-300",
    "#99f6e4",
  ],
  indigo: [
    "bg-indigo-100",
    "text-indigo-700",
    "from-indigo-400 to-sky-300",
    "#c7d2fe",
  ],
  rose: [
    "bg-rose-100",
    "text-rose-700",
    "from-rose-400 to-pink-300",
    "#fecdd3",
  ],
  amber: [
    "bg-amber-100",
    "text-amber-700",
    "from-amber-400 to-orange-300",
    "#fde68a",
  ],
  sky: ["bg-sky-100", "text-sky-700", "from-sky-400 to-cyan-300", "#bae6fd"],
  violet: [
    "bg-violet-100",
    "text-violet-700",
    "from-violet-400 to-fuchsia-300",
    "#ddd6fe",
  ],
  emerald: [
    "bg-emerald-100",
    "text-emerald-700",
    "from-emerald-400 to-teal-300",
    "#a7f3d0",
  ],
  fuchsia: [
    "bg-fuchsia-100",
    "text-fuchsia-700",
    "from-fuchsia-400 to-purple-300",
    "#f5d0fe",
  ],
};
const grid = document.getElementById("service-grid");
grid.innerHTML = services
  .map((s, i) => {
    const t = tone[s.tone];
    return `<article class="service-card group relative isolate overflow-hidden rounded-[26px] border border-white bg-white/85 p-6 shadow-[0_18px_60px_#1f3b4d0c] backdrop-blur transition-[border-color,box-shadow] duration-300 hover:border-slate-200 hover:shadow-[0_28px_70px_#19384b18]" data-group="${s.group}" style="--glow:${t[3]};animation-delay:${i * 70}ms"><div class="absolute -right-12 -top-14 -z-10 h-36 w-36 rounded-full ${t[0]} opacity-50 blur-2xl transition-transform duration-500 group-hover:scale-150"></div><div class="flex items-start justify-between"><span class="service-icon grid h-14 w-14 place-items-center rounded-2xl ${t[0]} ${t[1]} shadow-[inset_0_1px_#fff,0_8px_18px_#1f3b4d12]"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-7 w-7">${s.icon}</svg></span><span class="text-[10px] font-bold tracking-[.15em] text-slate-300">${String(i + 1).padStart(2, "0")}</span></div><h2 class="mt-6 min-h-[3.5rem] text-xl font-semibold leading-snug tracking-[-.035em] text-slate-900">${s.title}</h2><ul class="mt-4 space-y-3">${s.items.map((item) => `<li class="flex items-start gap-2.5 text-sm leading-5 text-slate-500"><span class="mt-0.5 grid h-4 w-4 flex-none place-items-center rounded-full ${t[0]} ${t[1]} text-[10px] font-bold" aria-hidden="true">✓</span><span>${item}</span></li>`).join("")}</ul><div class="mt-6 h-1 w-12 origin-left rounded-full bg-gradient-to-r ${t[2]} transition-all duration-500 group-hover:w-full"></div></article>`;
  })
  .join("");
const buttons = [...document.querySelectorAll(".filter-btn")],
  status = document.getElementById("filter-status");
buttons.forEach((button) =>
  button.addEventListener("click", () => {
    const filter = button.dataset.filter;
    let count = 0;
    buttons.forEach((b) => {
      const active = b === button;
      b.setAttribute("aria-pressed", active);
      b.classList.toggle("bg-teal-700", active);
      b.classList.toggle("border-teal-700", active);
      b.classList.toggle("text-white", active);
      b.classList.toggle("shadow-md", active);
      b.classList.toggle("bg-white/80", !active);
      b.classList.toggle("border-slate-200", !active);
      b.classList.toggle("text-slate-600", !active);
    });
    grid.querySelectorAll(".service-card").forEach((card) => {
      const show = filter === "all" || card.dataset.group === filter;
      card.hidden = !show;
      if (show) count++;
    });
    status.textContent = `Showing ${count} ${count === 1 ? "service" : "services"}.`;
  }),
);
if (
  matchMedia("(pointer:fine)").matches &&
  !matchMedia("(prefers-reduced-motion: reduce)").matches
) {
  grid.addEventListener("pointermove", (event) => {
    const card = event.target.closest(".service-card");
    if (!card) return;
    const r = card.getBoundingClientRect(),
      x = (event.clientX - r.left) / r.width,
      y = (event.clientY - r.top) / r.height;
    card.style.setProperty("--mx", `${x * 100}%`);
    card.style.setProperty("--my", `${y * 100}%`);
    card.style.transform = `perspective(900px) rotateX(${(0.5 - y) * 4}deg) rotateY(${(x - 0.5) * 5}deg) translateY(-3px)`;
  });
  grid.addEventListener("pointerout", (event) => {
    const card = event.target.closest(".service-card");
    if (card && !card.contains(event.relatedTarget))
      card.style.transform =
        "perspective(900px) rotateX(0) rotateY(0) translateY(0)";
  });
}

const members = [
  {
    name: "Christian Generao",
    role: "President / CEO",
    kicker: "Leadership · JC VA Agency",
    bio: "The highest-ranking executive within the organization and is responsible for providing strategic leadership, vision, and direction.",
    image: "assets/img/team/ceo-nobg.png",
    alt: "Christian Generao, President and CEO",
    social: [
      [
        "f",
        "https://www.facebook.com/profile.php?id=61593148562409",
        "Facebook",
      ],
      [
        "in",
        "https://www.linkedin.com/in/christian-generao-1263b2398/",
        "Linkedin",
      ],
    ],
  },
  {
    name: "Shiny Lynn Reyes",
    role: "Finance Head",
    kicker: "Finance · JC VA Agency",
    bio: "Provides high-level administrative support to senior executives, ensuring the smooth operation of executive offices.",
    image: "assets/img/team/shiny-formal-nobg.png",
    social: [
      ["f", "https://www.facebook.com/shinylynn.reyes", "Facebook"],
      [
        "in",
        "https://www.linkedin.com/in/shiny-lynn-reyes-749795234/",
        "Linkedin",
      ],
    ],
  },
  {
    name: "Jeriel Ocampo",
    role: "General Manager",
    kicker: "Operations · JC VA Agency",
    bio: "Oversees the daily operations, strategic planning, and overall performance of the organization.",
    image: "assets/img/team/manager-nobg.png",
    social: [["f", "https://www.facebook.com/jeriel.ocampo.332", "Facebook"]],
  },
  {
    name: "Alvin Lazona",
    role: "Workforce Manager",
    kicker: "Administrator · JC VA Agency",
    bio: "General Administrator Manager Coordinates administrative systems, records, and internal support..",
    initials: "AL",
    social: [["f", "", "Facebook"]],
  },
  {
    name: "Alfie Astillero ",
    role: "Senior Operations Manager",
    kicker: "Operations · JC VA Agency",
    bio: "Senior Operations Manager Supports operations planning and keeps service delivery moving.",
    image: "assets/img/team/alfie-formal-nobg.png",
    social: [["f", "", "Facebook"]],
  },
  {
    name: "Prince Valencia",
    role: "Executive Admin Assistant",
    kicker: "Executive Support · JC VA Agency",
    bio: "Provides executive-level administrative and operational support, ensuring seamless coordination, efficient workflows, and effective communication across the organization.",
    image: "assets/img/team/prince-formal-nobg.png",
    social: [["f", "", "Facebook"]],
  },
  {
    name: "Joniver Trinchera ",
    role: "Senior It Specialist",
    kicker: "Technology · JC VA Agency",
    bio: "Plays a key role in managing, supporting, and optimizing an organization’s infrastructure.",
    image: "assets/img/team/jonee-formal-nobg.png",
    social: [["f", "", "Facebook"]],
  },
  {
    name: "Rochelle Ornacho ",
    role: "Finance & Accounting",
    kicker: "Finance · JC VA Agency",
    bio: "Manages financial records, budgeting, invoicing, and expense tracking, ensuring accurate financial reporting, regulatory compliance, and efficient financial operations across the organization.",
    image: "assets/img/team/rochelle-formal-nobg.png",
    social: [["f", "", "Facebook"]],
  },
  {
    name: "Jomel Hedriana",
    role: "IT Specialist",
    kicker: "Technology · JC VA Agency",
    bio: "Plays a key role in managing, supporting, and optimizing an organization’s infrastructure.",
    image: "assets/img/team/mel-formal-nobg.png",
    social: [["f", "", "Facebook"]],
  },
];
const strip = document.getElementById("member-strip"),
  image = document.getElementById("profile-image"),
  initials = document.getElementById("profile-initials");
let current = 0;
strip.innerHTML = members
  .map(
    (m, i) =>
      '<button class="team-tab group flex min-w-[118px] flex-1 flex-col items-center rounded-2xl px-3 py-3 text-center transition hover:bg-white/70 focus:outline-none focus:ring-2 focus:ring-teal-600" role="tab" aria-selected="' +
      (i === 0) +
      '" aria-controls="profile-copy" tabindex="' +
      (i === 0 ? 0 : -1) +
      '" data-index="' +
      i +
      '"><span class="thumb-ring grid h-12 w-12 place-items-center overflow-hidden rounded-full border border-white bg-gradient-to-br from-teal-100 to-indigo-100 text-sm font-semibold text-teal-800 transition">' +
      (m.image
        ? '<img src="' +
          m.image +
          '" alt="" class="h-full w-full object-cover object-top">'
        : m.initials) +
      '</span><span class="mt-2 text-[11px] font-semibold text-slate-800">' +
      m.name.split(" ")[0] +
      " " +
      m.name.split(" ").slice(-1)[0] +
      '</span><span class="mt-1 max-w-full truncate text-[9px] text-slate-500">' +
      m.role +
      "</span></button>",
  )
  .join("");
const teamTabs = [...strip.querySelectorAll(".team-tab")];
function showMember(index) {
  current = (index + members.length) % members.length;
  const m = members[current],
    copy = document.getElementById("profile-copy");
  copy.classList.remove("profile-copy");
  void copy.offsetWidth;
  copy.classList.add("profile-copy");
  document.getElementById("profile-name").textContent = m.name;
  document.getElementById("profile-role").textContent = m.role;
  document.getElementById("profile-kicker").textContent = m.kicker;
  document.getElementById("profile-bio").textContent = m.bio;
  document.getElementById("profile-count").innerHTML =
    String(current + 1).padStart(2, "0") +
    ' <span class="text-slate-300">/</span> ' +
    String(members.length).padStart(2, "0");
  if (m.image) {
    image.src = m.image;
    image.alt = m.alt;
    image.classList.remove("hidden");
    initials.classList.add("hidden");
  } else {
    image.classList.add("hidden");
    initials.textContent = m.initials;
    initials.classList.remove("hidden");
    initials.classList.add("grid");
  }
  document.getElementById("profile-social").innerHTML = m.social
    .map(function (item) {
      return (
        '<a href="' +
        item[1] +
        '" target="_blank" rel="noopener noreferrer" aria-label="' +
        item[2] +
        " for " +
        m.name +
        '" class="grid h-9 w-9 place-items-center rounded-full border border-slate-300 bg-white/50 text-xs font-bold text-slate-600 transition hover:border-teal-700 hover:bg-teal-800 hover:text-white">' +
        item[0] +
        "</a>"
      );
    })
    .join("");
  teamTabs.forEach(function (tab, i) {
    const active = i === current;
    tab.setAttribute("aria-selected", active);
    tab.tabIndex = active ? 0 : -1;
    tab.classList.toggle("opacity-70", !active);
    tab.classList.toggle("bg-white/70", active);
    tab.classList.toggle("opacity-100", active);
  });
  teamTabs[current].scrollIntoView({
    behavior: matchMedia("(prefers-reduced-motion: reduce)").matches
      ? "auto"
      : "smooth",
    block: "nearest",
    inline: "center",
  });
}
teamTabs.forEach(function (tab, i) {
  tab.addEventListener("click", function () {
    showMember(i);
  });
  tab.addEventListener("keydown", function (e) {
    if (["ArrowRight", "ArrowDown"].includes(e.key)) {
      e.preventDefault();
      showMember(current + 1);
      teamTabs[current].focus();
    } else if (["ArrowLeft", "ArrowUp"].includes(e.key)) {
      e.preventDefault();
      showMember(current - 1);
      teamTabs[current].focus();
    } else if (e.key === "Home") {
      e.preventDefault();
      showMember(0);
      teamTabs[0].focus();
    } else if (e.key === "End") {
      e.preventDefault();
      showMember(members.length - 1);
      teamTabs[current].focus();
    }
  });
});
document.getElementById("prev-member").addEventListener("click", function () {
  showMember(current - 1);
});
document.getElementById("next-member").addEventListener("click", function () {
  showMember(current + 1);
});
// Automatically rotate through the team while the section is not being used.
// Pause on hover, keyboard focus, hidden tabs, or reduced-motion preferences.
const teamSection = document.getElementById("team");
const teamMotionPreference = window.matchMedia(
  "(prefers-reduced-motion: reduce)",
);
let teamRotationTimer = null;
function stopTeamRotation() {
  if (teamRotationTimer !== null) {
    window.clearInterval(teamRotationTimer);
    teamRotationTimer = null;
  }
}
function startTeamRotation() {
  stopTeamRotation();
  if (
    !teamSection ||
    teamMotionPreference.matches ||
    document.hidden ||
    teamSection.matches(":hover") ||
    teamSection.contains(document.activeElement)
  )
    return;
  teamRotationTimer = window.setInterval(() => showMember(current + 1), 5500);
}
if (teamSection) {
  teamSection.addEventListener("pointerenter", stopTeamRotation);
  teamSection.addEventListener("pointerleave", startTeamRotation);
  teamSection.addEventListener("focusin", stopTeamRotation);
  teamSection.addEventListener("focusout", () =>
    window.setTimeout(startTeamRotation, 0),
  );
  document.addEventListener("visibilitychange", startTeamRotation);
  teamMotionPreference.addEventListener?.("change", startTeamRotation);
  startTeamRotation();
}

const cards2 = [...document.querySelectorAll(".partner-card")];
if (
  matchMedia("(pointer:fine)").matches &&
  !matchMedia("(prefers-reduced-motion: reduce)").matches
) {
  cards2.forEach((card) => {
    card.addEventListener("pointermove", (e) => {
      const r = card.getBoundingClientRect(),
        x = (e.clientX - r.left) / r.width,
        y = (e.clientY - r.top) / r.height;
      card.style.setProperty("--mx", `${x * 100}%`);
      card.style.setProperty("--my", `${y * 100}%`);
      card.style.transform = `rotateX(${(0.5 - y) * 13}deg) rotateY(${(x - 0.5) * 15}deg) translateY(-5px)`;
    });
    card.addEventListener(
      "pointerleave",
      () => (card.style.transform = "rotateX(0) rotateY(0) translateY(0)"),
    );
  });
}

(function () {
  var message = document.getElementById("contact-message");
  var count = document.getElementById("contact-message-count");
  if (message && count) {
    var updateCount = function () {
      count.textContent = message.value.length;
    };
    message.addEventListener("input", updateCount);
    updateCount();
  }
})();
