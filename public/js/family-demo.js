const VALYNK_PROGRAMS = [
    {
        route: "flagship.html",
        name: "Mindset, Behaviour & Performance Development",
        image: "flagship",
        summary:
            "Build the human foundation behind academic success and lifelong achievement.",
        outcomes: [
            "Confidence and growth mindset",
            "Focus, responsibility and productive habits",
            "Emotional resilience and self-management",
        ],
    },
    {
        route: "VALYNK_CD02B_Academic_Excellence.html",
        name: "Academic, Learning & Excellence",
        image: "academic",
        summary: "Identify learning barriers and build effective study habits.",
        outcomes: [
            "Identify learning gaps",
            "Strengthen study strategies",
            "Build independent learning habits",
        ],
    },
    {
        route: "career.html",
        name: "Career Discovery, Education & Future Direction",
        image: "career",
        summary: "Explore interests, strengths and future education pathways.",
        outcomes: [
            "Discover interests and strengths",
            "Explore age-appropriate pathways",
            "Make informed education choices",
        ],
    },
    {
        route: "talent.html",
        name: "Talent & Ability Development",
        image: "talent",
        summary: "Identify and nurture individual strengths and abilities.",
        outcomes: [
            "Recognise emerging talents",
            "Explore opportunities to practise",
            "Develop confidence through purposeful activity",
        ],
    },
    {
        route: "leadership.html",
        name: "Leadership & Life Capabilities",
        image: "leadership",
        summary:
            "Develop practical capabilities for everyday life and leadership.",
        outcomes: [
            "Communication and collaboration",
            "Responsible decision-making",
            "Confidence and initiative",
        ],
    },
    {
        route: "digital.html",
        name: "Digital & Future Skills",
        image: "digital",
        summary:
            "Build confidence and adaptability in a changing digital world.",
        outcomes: [
            "Digital literacy and safety",
            "Creative problem-solving",
            "Age-appropriate future skills",
        ],
    },
    {
        route: "specialised.html",
        name: "Assessments, Therapy & Specialised Support",
        image: "specialised",
        summary:
            "Identify support needs and explore appropriate professional pathways.",
        outcomes: [
            "Clarify learning or developmental concerns",
            "Identify appropriate professional review",
            "Explore personalised support options",
        ],
    },
];
(() => {
    let profiles = [],
        editing = null,
        chosen = null;
    const root = document.querySelector("#va");
    const curricula = {
        "Kenyan Competency-Based Education": [
            "Pre-primary 1",
            "Pre-primary 2",
            ...Array.from({ length: 12 }, (_, i) => "Grade " + (i + 1)),
        ],
        "Kenyan 8-4-4": [
            "Standard 1",
            "Standard 2",
            "Standard 3",
            "Standard 4",
            "Standard 5",
            "Standard 6",
            "Standard 7",
            "Standard 8",
            "Form 1",
            "Form 2",
            "Form 3",
            "Form 4",
        ],
        "British / Cambridge": [
            "Early years",
            ...Array.from({ length: 13 }, (_, i) => "Year " + (i + 1)),
        ],
        "International Baccalaureate": [
            "Early years",
            "PYP",
            "MYP",
            "DP",
            "CP",
        ],
        "American curriculum": [
            "Kindergarten",
            ...Array.from({ length: 12 }, (_, i) => "Grade " + (i + 1)),
        ],
        Montessori: [
            "Early childhood",
            "Lower elementary",
            "Upper elementary",
            "Adolescent",
        ],
        Homeschooling: ["Early years", "Primary", "Secondary", "Other"],
        "Vocational / technical": [
            "Foundation",
            "Intermediate",
            "Advanced",
            "Other",
        ],
        "Alternative / other": ["Other"],
        "Not currently enrolled": ["Not applicable"],
    };
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    const opts = (arr, v) =>
        '<option value="">Select an option</option>' +
        arr
            .map(
                (x) =>
                    `<option ${x === v ? "selected" : ""}>${esc(x)}</option>`,
            )
            .join("");
    const age = (dob) => {
        const n = new Date(),
            b = new Date(dob + "T00:00:00");
        return (
            n.getFullYear() -
            b.getFullYear() -
            (n.getMonth() < b.getMonth() ||
            (n.getMonth() === b.getMonth() && n.getDate() < b.getDate())
                ? 1
                : 0)
        );
    };
    const button = (a, t, id = "") =>
        `<button type="button" class="va-btn" data-child="${a}" data-id="${id}">${t}</button>`;
    function form() {
        const p = profiles.find((x) => x.id === editing) || {};
        return `<article class="va-card"><h2>${editing ? "Edit child profile" : "Add a child"}</h2><p class="va-note">Fictional details only. This demonstration does not save data to a server or browser storage.</p><form id="child-form"><div class="child-grid"><label>Child’s preferred name<input name="name" required maxlength="100" value="${esc(p.name)}"></label><label>Date of birth<input type="date" name="dob" required value="${esc(p.dob)}"></label><label>Country of residence<input name="country" required value="${esc(p.country)}"></label><label>Relationship to child<select name="relationship" required>${opts(["Parent", "Legal guardian", "Other authorised caregiver"], p.relationship)}</select></label><label>Education status<select name="status" required>${opts(["In formal education", "Home education", "Alternative education", "Not currently enrolled"], p.status)}</select></label><label>Curriculum / education system<select name="curriculum" required>${opts(Object.keys(curricula), p.curriculum)}</select></label><label>Grade / developmental stage<select name="stage" required>${opts(curricula[p.curriculum] || [], p.stage)}</select></label><label>Other curriculum or stage (if applicable)<input name="other" value="${esc(p.other)}"></label><label>School / institution (optional)<input name="school" value="${esc(p.school)}"></label><label>Preferred language<input name="language" required value="${esc(p.language)}"></label><label class="child-wide">Accessibility or learning support (optional)<textarea name="support" maxlength="500">${esc(p.support)}</textarea></label></div><label class="child-consent"><input type="checkbox" name="consent" required ${p.consent ? "checked" : ""}> I confirm I am authorised to manage this child’s profile and agree to this demonstration use of fictional data.</label><p role="alert" class="child-error"></p><div class="child-actions">${button("cancel", "Cancel")}<button class="va-btn" type="submit">Save Child Profile</button></div></form></article>`;
    }
    let showing = false,
        query = "",
        view = "all";
    function render() {
        return `<h1>My Children</h1><p>Manage each child’s independent development journey.</p>${button("add", "+ Add a Child")}${showing ? form() : ""}<section class="va-card"><label>Search child profiles <input id="child-search" type="search" value="${esc(query)}" placeholder="Name or education stage"></label><p>${profiles.length} child profiles · Select a profile to manage its journey.</p></section><div class="va-grid" id="child-register">${profiles.map((p) => `<article class="va-card" data-profile-search="${esc([p.name, p.curriculum, p.stage].join(" ").toLowerCase())}"><div class="va-tag">CHILD PROFILE · ${esc(p.id)}</div><h2>${esc(p.name)}</h2><p>Age ${age(p.dob)} · ${esc(p.country)}</p><p>${esc(p.curriculum)} · ${esc(p.stage)}</p><p>${ValynkAssessment.records().filter((r) => r.child === p.id).length} assessments · ${ValynkEnrolment.records().filter((b) => b.child === p.id && b.status === "confirmed-demo").length} confirmed enrolments</p><p class="va-note">${esc(p.relationship)} · ${esc(p.language)} · Authority declared (demo)</p><div class="child-actions">${button("edit", "Edit Profile", p.id)}${button("assess", "Start Assessment", p.id)}${button("remove", "Remove", p.id)}</div></article>`).join("") || '<article class="va-card"><h2>No child profiles yet</h2><p>Add a child to begin their development journey.</p></article>'}</div>`;
    }
    function assessment() {
        return `<label for="child-select">Select child</label><select id="child-select">${opts(
            profiles.map((p) => p.id),
            chosen,
        ).replace(
            /<option( selected)?>(CD-[^<]+)<\/option>/g,
            (m, s, id) =>
                `<option value="${id}"${s || ""}>${esc(profiles.find((p) => p.id === id).name)}</option>`,
        )}</select><p class="va-note">Assessment questions will be implemented in Step 05. No assessment has been submitted.</p>${button("addFromAssessment", "Add a Child")}`;
    }
    root.addEventListener("click", (e) => {
        const b = e.target.closest("[data-child]");
        if (!b || window.ValynkDelegation?.isChild()) return;
        const a = b.dataset.child,
            id = b.dataset.id;
        if (a === "add" || a === "addFromAssessment") {
            editing = null;
            showing = true;
            window.VALYNKAccount.go("My Children");
        } else if (a === "edit") {
            editing = id;
            showing = true;
            window.VALYNKAccount.refresh();
        } else if (a === "cancel") {
            showing = false;
            editing = null;
            window.VALYNKAccount.refresh();
        } else if (a === "assess") {
            chosen = id;
            window.ValynkAssessment.selectChild(id);
            window.VALYNKAccount.go("Assessments");
        } else if (a === "remove") {
            if (
                ValynkEnrolment.records().some((b) => b.child === id) ||
                ValynkPayments.orders().some((o) => o.children.includes(id))
            ) {
                alert(
                    "This profile has linked financial or booking records. Contact support for an authorised removal review.",
                );
                return;
            }
            if (confirm("Remove this demonstration profile?")) {
                window.ValynkAssessment?.remove(id);
                profiles = profiles.filter((p) => p.id !== id);
                if (chosen === id) chosen = null;
                showing = false;
                editing = null;
                window.VALYNKAccount.refresh();
            }
        }
    });
    root.addEventListener("input", (e) => {
        if (e.target.id === "child-search") {
            query = e.target.value;
            root.querySelectorAll("[data-profile-search]").forEach(
                (c) =>
                    (c.hidden = !c.dataset.profileSearch.includes(
                        query.toLowerCase(),
                    )),
            );
        }
    });
    root.addEventListener("change", (e) => {
        if (e.target.name === "curriculum") {
            e.target.form.elements.stage.innerHTML = opts(
                curricula[e.target.value] || [],
            );
        }
        if (e.target.id === "child-select") chosen = e.target.value;
    });
    root.addEventListener("submit", (e) => {
        if (e.target.id !== "child-form" || window.ValynkDelegation?.isChild())
            return;
        e.preventDefault();
        const f = e.target,
            p = Object.fromEntries(new FormData(f));
        if (
            !p.name.trim() ||
            !p.country.trim() ||
            !p.language.trim() ||
            !Number.isFinite(age(p.dob)) ||
            age(p.dob) < 5 ||
            age(p.dob) > 18 ||
            !curricula[p.curriculum]?.includes(p.stage)
        ) {
            f.querySelector(".child-error").textContent =
                "Enter valid details for a child aged 5–18 and select a valid education stage.";
            return;
        }
        p.id =
            editing ||
            "CD-" +
                (
                    globalThis.crypto?.randomUUID?.() ||
                    Math.random().toString(36).slice(2)
                ).slice(0, 8);
        p.consent = true;
        profiles = profiles.filter((x) => x.id !== p.id);
        profiles.push(p);
        chosen = p.id;
        showing = false;
        editing = null;
        window.VALYNKAccount.refresh();
    });
    window.ValynkChildren = {
        render,
        assessment,
        profiles: () => profiles.map((p) => ({ ...p })),
        selected: () => chosen,
        count() {
            return profiles.length;
        },
        reset() {
            profiles = [];
            chosen = null;
            editing = null;
            showing = false;
            query = "";
        },
    };
})();
const ASSESSMENT_ITEMS = [
    [
        "Starts tasks independently",
        "Maintains attention on age-appropriate tasks",
        "Persists when work is difficult",
        "Manages frustration constructively",
        "Needs reminders to finish tasks",
        "Distractions interfere with routines",
        "Avoids challenges for fear of mistakes",
        "Struggles to manage strong emotions",
        "Build confidence",
        "Improve focus",
        "Develop responsibility",
        "Strengthen emotional resilience",
    ],
    [
        "Understands current learning material",
        "Completes learning tasks",
        "Uses effective study strategies",
        "Asks for help when needed",
        "Has gaps in foundational knowledge",
        "Struggles to organise learning time",
        "Finds reading or numeracy tasks difficult",
        "Feels discouraged by learning challenges",
        "Close learning gaps",
        "Improve study habits",
        "Build learning confidence",
        "Develop independent learning",
    ],
    [
        "Expresses interests",
        "Recognises personal strengths",
        "Explores age-appropriate future possibilities",
        "Discusses learning choices",
        "Needs help identifying interests",
        "Has limited exposure to possible pathways",
        "Feels uncertain about choices",
        "Needs guidance connecting strengths to learning",
        "Discover interests",
        "Identify strengths",
        "Explore future pathways",
        "Make informed choices",
    ],
    [
        "Enjoys creative or practical activities",
        "Practises preferred activities",
        "Shows curiosity about new skills",
        "Shares achievements",
        "Has limited opportunities to explore talents",
        "Needs guidance developing skills",
        "Loses motivation during practice",
        "Needs encouragement to try new activities",
        "Discover talents",
        "Develop skills",
        "Build confidence",
        "Create practice routines",
    ],
    [
        "Communicates needs clearly",
        "Works cooperatively",
        "Makes age-appropriate decisions",
        "Takes responsibility",
        "Needs help expressing ideas",
        "Finds teamwork difficult",
        "Struggles with decision-making",
        "Needs support resolving disagreements",
        "Build communication",
        "Develop teamwork",
        "Strengthen decision-making",
        "Develop leadership",
    ],
    [
        "Uses digital tools appropriately for age",
        "Follows online safety guidance",
        "Solves problems using available tools",
        "Creates or learns with technology",
        "Needs help recognising online risks",
        "Has limited access to suitable tools",
        "Needs guidance balancing screen use",
        "Needs support evaluating online information",
        "Build digital literacy",
        "Improve online safety",
        "Develop creative technology skills",
        "Strengthen problem-solving",
    ],
    [
        "Communicates support needs",
        "Participates in daily activities",
        "Accesses appropriate learning support",
        "Has supportive routines",
        "Needs support with communication",
        "Experiences barriers to participation",
        "Needs help accessing appropriate services",
        "Existing support may need review",
        "Clarify support needs",
        "Improve access to support",
        "Strengthen daily participation",
        "Explore professional guidance",
    ],
];
(() => {
    let step = 0,
        child = "",
        program = 0,
        answers = {},
        records = [],
        started = false;
    const root = document.querySelector("#va"),
        esc = (s) =>
            String(s ?? "").replace(
                /[&<>"']/g,
                (c) =>
                    ({
                        "&": "&amp;",
                        "<": "&lt;",
                        ">": "&gt;",
                        '"': "&quot;",
                        "'": "&#39;",
                    })[c],
            );
    const sections = [
        "Child & program",
        "Current situation",
        "Development needs",
        "Desired outcomes",
        "Review & submit",
    ];
    const opts = [
        "Never",
        "Sometimes",
        "Often",
        "Consistently",
        "Not sure / not applicable",
    ];
    const priorities = [
        "Not a priority",
        "Low priority",
        "Important",
        "High priority",
        "Not sure / not applicable",
    ];
    const btn = (a, t) => `<button type="button" data-as="${a}">${t}</button>`;
    function render(p) {
        if (!started) {
            program = Math.max(0, VALYNK_PROGRAMS.indexOf(p));
            child = window.ValynkChildren.selected() || "";
            started = true;
        }
        const profiles = window.ValynkChildren.profiles();
        let content = "";
        if (step === 0) {
            content = `<label>Preferred program<select id="as-program">${VALYNK_PROGRAMS.map((p, i) => `<option value="${i}" ${i === program ? "selected" : ""}>${esc(p.name)}</option>`).join("")}</select></label><label>Child profile<select id="as-child"><option value="">Select child</option>${profiles.map((p) => `<option value="${esc(p.id)}" ${child === p.id ? "selected" : ""}>${esc(p.name)}</option>`).join("")}</select></label><p>Confirm the selected child’s profile in My Children before proceeding.</p>${btn("add", "Manage child profiles")}`;
        } else if (step < 4) {
            content = ASSESSMENT_ITEMS[program]
                .slice((step - 1) * 4, step * 4)
                .map((q, i) => {
                    const n = (step - 1) * 4 + i;
                    return `<fieldset><legend>${n + 1}. ${esc(q)}</legend>${(step === 3 ? priorities : opts).map((v, j) => `<label class="as-option"><input type="radio" name="as-${n}" value="${j}" ${answers[n] === j ? "checked" : ""}>${v}</label>`).join("")}</fieldset>`;
                })
                .join("");
        } else if (step === 4) {
            content = `<h2>Review responses</h2><p>${esc(profiles.find((p) => p.id === child)?.name)} · ${esc(VALYNK_PROGRAMS[program].name)}</p>${ASSESSMENT_ITEMS[program].map((q, i) => `<p><strong>${i + 1}. ${esc(q)}</strong><br>${esc((i >= 8 ? priorities : opts)[answers[i]])}</p>`).join("")}<label class="as-option"><input id="as-confirm" type="checkbox"> I confirm these responses reflect my observations.</label>`;
        } else {
            content =
                "<h2>Assessment submitted</h2><p>Your demonstration responses have been recorded for this session. View the preliminary report overview in My Reports. No diagnosis or validated score has been generated.</p>" +
                btn("new", "Start another assessment");
        }
        return `<h1>Development assessment</h1><p>Fictional data only. Drafts remain in memory until sign-out or reload. These questions are provisional and not clinically validated.</p><section class="va-card as-card"><ol class="as-progress">${sections.map((s, i) => `<li ${i === step ? 'aria-current="step"' : ""}>${i + 1}. ${s}</li>`).join("")}</ol>${content}<p id="as-error" role="alert"></p><div class="child-actions">${step > 0 && step < 5 ? btn("back", "Back") : ""}${step < 4 ? btn("next", "Continue") : step === 4 ? btn("submit", "Submit assessment") : ""}</div></section><section class="va-card"><h2>Submitted assessments</h2>${records.map((r) => `<p>${esc(r.id)} · ${esc(VALYNK_PROGRAMS[r.program].name)} · ${esc(profiles.find((p) => p.id === r.child)?.name || "Removed profile")}</p>`).join("") || "<p>No submissions yet.</p>"}</section>`;
    }
    function error(s) {
        root.querySelector("#as-error").textContent = s;
    }
    root.addEventListener("change", (e) => {
        let t = e.target;
        if (t.id === "as-program") {
            program = +t.value;
            answers = {};
        }
        if (t.id === "as-child") {
            child = t.value;
            answers = {};
        }
        if (t.name?.startsWith("as-")) answers[+t.name.slice(3)] = +t.value;
    });
    root.addEventListener("click", (e) => {
        const b = e.target.closest("[data-as]");
        if (!b) return;
        const a = b.dataset.as;
        if (a === "add") {
            window.VALYNKAccount.go("My Children");
            return;
        }
        if (a === "back") step--;
        if (a === "next") {
            if (
                step === 0 &&
                !window.ValynkChildren.profiles().some((p) => p.id === child)
            )
                return error("Select a child first.");
            if (
                step > 0 &&
                Array.from({ length: 4 }, (_, i) => (step - 1) * 4 + i).some(
                    (i) => answers[i] === undefined,
                )
            )
                return error("Answer all four questions.");
            step++;
        }
        if (a === "submit") {
            if (!root.querySelector("#as-confirm").checked)
                return error("Confirm your responses first.");
            if (
                Object.keys(answers).length !== 12 ||
                !window.ValynkChildren.profiles().some((p) => p.id === child)
            )
                return error(
                    "Complete all responses and select a valid child.",
                );
            records.push({
                id: "AS-" + (crypto.randomUUID?.() || Date.now()).toString(),
                child,
                program,
                submittedAt: new Date().toISOString(),
                instrumentVersion: "demo-1",
                answers: { ...answers },
            });
            step = 5;
            window.ValynkReports.select(records.at(-1).id);
            window.VALYNKAccount.go("My Reports");
            return;
        }
        if (a === "new") {
            step = 0;
            answers = {};
            child = window.ValynkChildren.selected() || "";
        }
        window.VALYNKAccount.refresh();
    });
    window.ValynkAssessment = {
        render,
        draft() {
            return step < 5 && started
                ? {
                      child,
                      program,
                      step,
                      answered: Object.keys(answers).length,
                  }
                : null;
        },
        start() {
            step = 0;
            answers = {};
            started = false;
        },
        selectChild(id) {
            child = id;
            step = 0;
            answers = {};
        },
        records: () =>
            records.map((r) => ({ ...r, answers: { ...r.answers } })),
        remove(id) {
            records = records.filter((r) => r.child !== id);
            if (child === id) {
                child = "";
                step = 0;
                answers = {};
            }
        },
        reset() {
            step = 0;
            child = "";
            program = 0;
            answers = {};
            records = [];
            started = false;
        },
    };
})();
/* Provisional descriptive rules, not a validated instrument. */
function analyseAssessment(items, answers) {
    const known = (i) =>
        Number.isInteger(answers[i]) && answers[i] >= 0 && answers[i] <= 3;
    const current = items
        .slice(0, 4)
        .map((label, i) => ({ label, value: known(i) ? answers[i] : null }));
    const barriers = items
        .slice(4, 8)
        .map((label, i) => ({
            label,
            value: known(i + 4) ? answers[i + 4] : null,
        }));
    const goals = items
        .slice(8, 12)
        .map((label, i) => ({
            label,
            value: known(i + 8) ? answers[i + 8] : null,
        }));
    const usable = current
        .concat(barriers)
        .filter((x) => x.value !== null).length;
    return {
        usable,
        sufficient: usable >= 6,
        strengths: current.filter((x) => x.value >= 2),
        needs: current.filter((x) => x.value !== null && x.value <= 1),
        barriers: barriers.filter((x) => x.value >= 2),
        goals: goals.filter((x) => x.value >= 2),
        unknown: current.concat(barriers).filter((x) => x.value === null),
    };
}
(() => {
    const root = document.querySelector("#va");
    let selected = null;
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    function render() {
        const records = window.ValynkAssessment.records();
        const r = records.find((x) => x.id === selected) || records.at(-1);
        if (!r)
            return '<h1>My Reports</h1><section class="va-card">No submitted assessments yet. <button data-va="Assessments">Start assessment</button></section>';
        selected = r.id;
        const p = window.ValynkChildren.profiles().find(
            (x) => x.id === r.child,
        );
        const a = analyseAssessment(ASSESSMENT_ITEMS[r.program], r.answers);
        const list = (title, items, empty) =>
            `<section class="va-card"><h2>${title}</h2>${items.length ? "<ul>" + items.map((x) => "<li>" + esc(x.label) + "</li>").join("") + "</ul>" : "<p>" + empty + "</p>"}</section>`;
        return `<h1>Development report overview</h1><p>Parent-reported observations · provisional, non-clinical interpretation</p><label>Assessment<select id="report-select">${records.map((x) => `<option value="${esc(x.id)}" ${x.id === r.id ? "selected" : ""}>${esc(window.ValynkChildren.profiles().find((p) => p.id === x.child)?.name)} · ${esc(VALYNK_PROGRAMS[x.program].name)} · ${esc(x.id.slice(0, 12))}</option>`).join("")}</select></label><section class="va-card va-hero"><span>PERSONALISED OVERVIEW</span><h2>${esc(p?.name)} · ${esc(VALYNK_PROGRAMS[r.program].name)}</h2><p>Reference: ${esc(r.id)}</p><p>${a.usable} of 8 observation items answered with usable responses.</p><p>${a.sufficient ? "Preliminary observations are available." : "Insufficient observations for a consolidated interpretation. Gather more information before drawing conclusions."}</p></section><div class="va-grid">${list("Observed strengths", a.strengths, "No frequent strengths reported in these items; this does not establish absence of strengths.")}${list("Capabilities to explore", a.needs, "No infrequent capabilities reported in these items.")}${list("Reported barriers", a.barriers, "No frequent barriers reported in these items.")}${list("Parent priorities", a.goals, "No high or important priorities selected.")}${list("Areas needing clarification", a.unknown, "No unknown observation responses.")}</div><section class="va-card"><h2>What happens next?</h2><p>These observations do not diagnose a condition or establish program suitability. Discuss persistent concerns with a qualified professional. If there is immediate danger, seek local emergency assistance; safety guidance does not require a subscription.</p><p>${r.program === 6 ? "Specialised support requires qualified professional review. " : ""}Full reports and suitable program recommendations require further validation and applicable entitlement.</p><button class="va-primary" data-report-sub="${esc(r.id)}">Subscribe &amp; Unlock Full Assessment Report</button><p>Review coverage and pricing. No payment or report unlock occurs in this preview.</p></section>`;
    }
    root.addEventListener("click", (e) => {
        const b = e.target.closest("[data-report-sub]");
        if (b) {
            ValynkSubscription.fromReport(b.dataset.reportSub);
            VALYNKAccount.go("Subscription");
        }
    });
    root.addEventListener("change", (e) => {
        if (e.target.id === "report-select") {
            selected = e.target.value;
            window.VALYNKAccount.refresh();
        }
    });
    window.ValynkReports = {
        render,
        selectedId() {
            return selected;
        },
        select(id) {
            selected = id;
        },
        reset() {
            selected = null;
        },
    };
})();
function coveragePrice(n) {
    return Number.isInteger(n) && n >= 1 && n <= 3 ? 150 + 100 * (n - 1) : null;
}
(() => {
    const root = document.querySelector("#va");
    let chosen = new Set(),
        quote = null,
        report = null;
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    function render() {
        const profiles = ValynkChildren.profiles();
        const ids = new Set(profiles.map((p) => p.id));
        chosen = new Set([...chosen].filter((x) => ids.has(x)));
        const r = ValynkAssessment.records().find((x) => x.id === report);
        const n = chosen.size,
            price = coveragePrice(n);
        return `<h1>Subscription & coverage</h1>${ValynkFinance.coverage()}<p>Choose the children to cover. No subscription is activated in this demonstration.</p><div class="va-grid">${[1, 2, 3].map((i) => `<section class="va-card"><h2>${i} ${i === 1 ? "child" : "children"}</h2><strong>KES ${coveragePrice(i)}</strong><p>Save KES ${150 * i - coveragePrice(i)} compared with individual pricing.</p></section>`).join("")}</div><section class="va-card"><h2>Select beneficiaries</h2>${r ? `<p>Requested report: ${esc(r.id)}. Its beneficiary must be included.</p>` : ""}${profiles.length ? profiles.map((p) => `<label class="coverage-row"><input type="checkbox" data-cover="${esc(p.id)}" ${chosen.has(p.id) ? "checked" : ""}> ${esc(p.name)}</label>`).join("") : '<p>No child profiles yet.</p><button data-va="My Children">Add a child</button>'}<p>${n} selected</p><h2>${price === null ? (n ? "Group pricing pending approval" : "Select at least one child") : "KES " + price}</h2>${r && !chosen.has(r.child) ? "<p>Include the beneficiary of the requested report to continue.</p>" : ""}<p>Duration, renewal and additional report fees are not yet approved. Program fees are separate.</p><button class="va-primary" data-sub="quote" ${price === null || (r && !chosen.has(r.child)) ? "disabled" : ""}>Review coverage / report selection</button></section><section class="va-card"><h2>Subscription benefits</h2><p>Applicable first report entitlement, suitable program discovery, booking access and development tracking after verified payment. Additional assessments require separate report entitlements. Initial report allocation per account or child remains pending approval.</p></section>${quote ? `<section class="va-card"><h2>Draft selection</h2><p>${esc(quote.id)} · KES ${quote.price} · ${quote.children.length} children</p><p>Demo only. Additional report test fee KES 50 is fictional. Not payable: commercial terms and payment integration pending. No entitlement granted.</p><button data-va="Payments">Continue to payment simulation</button></section>` : ""}`;
    }
    root.addEventListener("change", (e) => {
        if (!e.target.matches("[data-cover]")) return;
        const id = e.target.dataset.cover;
        e.target.checked ? chosen.add(id) : chosen.delete(id);
        quote = null;
        VALYNKAccount.refresh();
    });
    root.addEventListener("click", (e) => {
        if (!e.target.closest('[data-sub="quote"]')) return;
        const price = coveragePrice(chosen.size),
            r = ValynkAssessment.records().find((x) => x.id === report);
        if (price === null || (r && !chosen.has(r.child))) return;
        const covered = ValynkFinance.covered();
        const existing = r && covered.includes(r.child);
        if (
            existing &&
            ValynkPayments.orders().some(
                (o) => o.report === r.id && o.status === "verified-demo",
            )
        )
            return;
        if (existing && ![...chosen].every((id) => covered.includes(id))) {
            alert(
                "Select only covered children for an additional report. Coverage expansion policy is pending.",
            );
            return;
        }
        quote = {
            id: "DRAFT-" + crypto.randomUUID(),
            kind: existing ? "report" : "subscription",
            price: existing ? ValynkFinance.demoReportFee : price,
            children: existing ? [r.child] : [...chosen],
            report,
        };
        VALYNKAccount.refresh();
    });
    window.ValynkSubscription = {
        render,
        getQuote() {
            return quote ? JSON.parse(JSON.stringify(quote)) : null;
        },
        fromReport(id) {
            report = id;
            quote = null;
            const r = ValynkAssessment.records().find((x) => x.id === id);
            if (r) chosen.add(r.child);
        },
        reset() {
            chosen.clear();
            quote = null;
            report = null;
        },
    };
})();
function verifyDemo(order, event) {
    return (
        order.status === "pending" &&
        event.reference === order.id &&
        event.amount === order.amount &&
        event.currency === "KES" &&
        event.result === "success"
    );
}
(() => {
    const root = document.querySelector("#va");
    let orders = [],
        notes = [];
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    function render() {
        const q = ValynkSubscription.getQuote();
        return `<h1>Payments & Statements</h1>${ValynkFinance.summary()}<section class="va-card"><h2>Payment sandbox</h2><p>Simulation only. No money collected, no real subscription or report activated. Commercial terms remain pending.</p>${q ? `<p>${esc(q.id)} · KES ${q.price} · ${q.children.length} beneficiaries</p><label>Method <select id="pay-method"><option>M-PESA (demo)</option><option>Card (demo)</option></select></label><button class="va-primary" data-pay="start" ${orders.some((o) => o.quote === q.id && ["pending", "verified-demo"].includes(o.status)) ? "disabled" : ""}>Create demonstration payment</button>` : '<p>Review a subscription selection first.</p><button data-va="Subscription">Select coverage</button>'}</section>${orders.map((o) => `<section class="va-card"><h2>${esc(o.id)}</h2><p>KES ${o.amount} · ${esc(o.method)} · ${esc(o.status)}</p><p>Coverage: ${o.children.length} · Report: ${esc(o.report || "None")}</p>${o.status === "pending" ? `<p>Simulate provider response (test only)</p>${["success", "failed", "expired", "mismatch"].map((x) => `<button data-pay="${x}" data-id="${o.id}">${x}</button>`).join(" ")}` : o.status === "verified-demo" ? `<p>Demo receipt ${esc(o.receipt)}. Simulated verification only; no live entitlement.</p><button data-va="My Reports">Return to report (demo unlock)</button>` : ""}</section>`).join("")}`;
    }
    function notifications() {
        return `<h1>Notifications</h1><p>In-app simulation only; no SMS or email sent.</p>${notes.length ? notes.map((n) => `<section class="va-card">${esc(n)}</section>`).join("") : "<p>No notifications yet.</p>"}`;
    }
    root.addEventListener("click", (e) => {
        const el = e.target.closest("[data-pay]");
        if (!el || ValynkDelegation.isChild()) return;
        const action = el.dataset.pay;
        if (action === "start") {
            const q = ValynkSubscription.getQuote();
            if (
                !q ||
                !q.children.every((id) =>
                    ValynkChildren.profiles().some((p) => p.id === id),
                ) ||
                !ValynkFinance.validQuote(q) ||
                orders.some(
                    (o) =>
                        o.quote === q.id &&
                        ["pending", "verified-demo"].includes(o.status),
                )
            )
                return;
            orders.push({
                kind: q.kind || "subscription",
                date: new Date().toISOString(),
                id: "DEMO-" + crypto.randomUUID(),
                quote: q.id,
                amount: q.price,
                children: [...q.children],
                report: q.report,
                method: root.querySelector("#pay-method").value,
                status: "pending",
            });
        } else {
            const o = orders.find((x) => x.id === el.dataset.id);
            if (!o || o.status !== "pending") return;
            if (
                action === "success" &&
                verifyDemo(o, {
                    reference: o.id,
                    amount: o.amount,
                    currency: "KES",
                    result: "success",
                })
            ) {
                o.status = "verified-demo";
                o.receipt = "RECEIPT-" + o.id;
                notes.push(
                    "Demonstration payment verified: " +
                        o.id +
                        " · KES " +
                        o.amount +
                        ". No live entitlement.",
                );
            } else if (action === "mismatch") {
                notes.push(
                    "Amount mismatch: " + o.id + " remains pending for review.",
                );
            } else if (["failed", "expired"].includes(action)) {
                o.status = action;
                notes.push("Demonstration payment " + action + ": " + o.id);
            }
        }
        VALYNKAccount.refresh();
    });
    window.ValynkPayments = {
        render,
        notifications,
        programPayment(b) {
            if (
                ValynkDelegation.isChild() ||
                !b ||
                b.status !== "reserved" ||
                orders.some((o) => o.booking === b.id)
            )
                return null;
            const o = {
                id: "DEMO-" + crypto.randomUUID(),
                kind: "program",
                booking: b.id,
                children: [b.child],
                report: null,
                amount: b.amount,
                status: "pending",
                date: new Date().toISOString(),
                method: "Program payment simulation",
            };
            if (
                !verifyDemo(o, {
                    reference: o.id,
                    amount: o.amount,
                    currency: "KES",
                    result: "success",
                })
            )
                return null;
            o.status = "verified-demo";
            o.receipt = "RECEIPT-" + o.id;
            orders.push(o);
            return o.receipt;
        },
        orders() {
            return JSON.parse(JSON.stringify(orders));
        },
        reset() {
            orders = [];
            notes = [];
        },
    };
})();
/* Synthetic catalogue only; no live intake or clinical suitability claims. */
function recommendDevelopment(record, analysis, age, catalogue) {
    if (!record || !analysis || !analysis.sufficient)
        return { state: "INSUFFICIENT_INFORMATION", items: [] };
    if (record.program === 6)
        return { state: "PROFESSIONAL_REVIEW", items: [] };
    if (!Number.isInteger(age) || age < 5 || age > 18)
        return { state: "AGE_REVIEW", items: [] };
    if (
        !analysis.needs.length &&
        !analysis.barriers.length &&
        !analysis.goals.length
    )
        return { state: "NO_IDENTIFIED_PRIORITY", items: [] };
    const items = catalogue.filter(
        (c) =>
            c.program === record.program &&
            c.published === true &&
            c.active === true &&
            c.ready === true &&
            c.capacity > 0 &&
            age >= c.minAge &&
            age <= c.maxAge &&
            c.reviewRequired === false,
    );
    return {
        state: items.length ? "DEMO_CANDIDATES" : "NO_AVAILABLE_INTAKE",
        items: items.slice(0, 3),
    };
}
const DEMO_INTAKES = Array.from({ length: 6 }, (_, program) => ({
    id: "DEMO-" + (program + 1),
    program,
    published: true,
    active: true,
    ready: true,
    capacity: 10,
    minAge: 5,
    maxAge: 18,
    reviewRequired: false,
    mode: "Illustrative delivery",
}));
function recommendationPanel(r) {
    const p = ValynkChildren.profiles().find((x) => x.id === r.child);
    const b = new Date(p?.dob + "T00:00:00"),
        n = new Date();
    const age =
        n.getFullYear() -
        b.getFullYear() -
        (n.getMonth() < b.getMonth() ||
        (n.getMonth() === b.getMonth() && n.getDate() < b.getDate())
            ? 1
            : 0);
    const a = analyseAssessment(ASSESSMENT_ITEMS[r.program], r.answers);
    const result = recommendDevelopment(r, a, age, DEMO_INTAKES);
    const messages = {
        INSUFFICIENT_INFORMATION:
            "Gather further observations before matching.",
        PROFESSIONAL_REVIEW:
            "Consult a qualified professional before selecting specialised support.",
        AGE_REVIEW: "Confirm age eligibility.",
        NO_IDENTIFIED_PRIORITY:
            "No clear priority identified; discuss goals before selecting a program.",
        NO_AVAILABLE_INTAKE:
            "No eligible demonstration intake. Contact support to discuss a waitlist or customised pathway.",
    };
    return `<section class="va-card"><h2>Suitable development pathways</h2><p>Demonstration catalogue only. No live availability, fees or booking.</p>${result.items.length ? result.items.map((c, i) => `<article class="va-card"><span class="va-tag">${i ? "Alternative" : "Primary candidate"} · illustrative</span><h3>${VALYNK_PROGRAMS[c.program].name}</h3><p>Matches the assessed program domain and reported development priorities. Individual suitability still requires confirmation.</p><p>${c.id} · ${c.mode}</p><button data-en="select" data-report="${r.id}" data-intake="${c.id}">Review demonstration enrolment</button></article>`).join("") : `<p>${messages[result.state]}</p>`}<p>Other program domains require their own assessment; no cross-domain suitability inferred.</p></section>`;
}
/* Demonstration only: production authorization must be server-side. */
function demoReportAllowed(record, orders) {
    return (
        !!record &&
        orders.some(
            (o) =>
                o.status === "verified-demo" &&
                o.report === record.id &&
                o.children.includes(record.child),
        )
    );
}
(() => {
    const root = document.querySelector("#va");
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    const base = ValynkReports.render;
    const guidance = [
        "Agree on one small daily routine together and observe how much prompting is needed.",
        "Ask the child to explain a learning task and identify one manageable next step.",
        "Discuss interests without pressuring the child to choose a career.",
        "Offer a low-pressure opportunity to practise an activity the child enjoys.",
        "Practise listening and shared decision-making in a familiar setting.",
        "Agree on safe, age-appropriate digital activities and supervision.",
        "Discuss persistent concerns with a qualified professional; avoid self-diagnosis.",
    ];
    function build(r) {
        const p = ValynkChildren.profiles().find((x) => x.id === r.child);
        const a = analyseAssessment(ASSESSMENT_ITEMS[r.program], r.answers);
        const lines = (items, empty) =>
            items.length
                ? "<ul>" +
                  items.map((x) => "<li>" + esc(x.label) + "</li>").join("") +
                  "</ul>"
                : "<p>" + empty + "</p>";
        return `<article class="va-card full-report"><p>DEMONSTRATION REPORT · NOT A CLINICAL ASSESSMENT</p><h1>Personalised development report</h1><h2>${esc(p?.name)} · ${esc(VALYNK_PROGRAMS[r.program].name)}</h2><p>Assessment reference: ${esc(r.id)}</p><h2>Executive summary</h2><p>${a.sufficient ? "Preliminary descriptive findings are available." : "Information is insufficient for a consolidated interpretation."} ${a.usable}/8 observation responses usable. Findings reflect parent reports, not independently verified abilities.</p><h2>Reported strengths</h2>${lines(a.strengths, "No frequent strengths reported in these items.")}<h2>Development opportunities</h2>${lines(a.needs, "No infrequent capabilities reported in these items.")}<h2>Reported barriers</h2>${lines(a.barriers, "No frequent barriers reported.")}<h2>Parent priorities</h2>${lines(a.goals, "No high priorities selected.")}<h2>Information gaps</h2>${lines(a.unknown, "No unknown observation responses.")}<h2>Suggested development objectives</h2>${a.sufficient ? lines(a.goals, "Agree on a meaningful objective with the child.") : "<p>Gather further observations before setting objectives.</p>"}<h2>Parent action plan</h2><p>${developmentPathway(r.program).guidance}</p><p>Suggested evidence: ${developmentPathway(r.program).evidence}.</p><p>Over the next two weeks, record examples of what helps, ask the child for feedback and review together. Adapt to age and accessibility needs.</p><h2>Development pathway</h2>${recommendationPanel(r)}<h2>Methodology and limitations</h2><p>12 provisional questions; eight observation items and four desired outcomes. Unknown observations are excluded. Goals are not evidence of deficits. No validated score or diagnosis. Seek qualified support for persistent concerns; immediate danger requires local emergency assistance.</p><button data-print-report>Print / save as PDF</button></article>`;
    }
    ValynkReports.render = function () {
        const html = base();
        const r = ValynkAssessment.records().find(
            (x) => x.id === ValynkReports.selectedId(),
        );
        return demoReportAllowed(r, ValynkPayments.orders())
            ? html.replace(
                  /<button class="va-primary" data-report-sub="[^"]+">[\s\S]*?<\/button><p>Review coverage and pricing. No payment or report unlock occurs in this preview.<\/p>/,
                  "<p>Demonstration report unlocked.</p>",
              ) + build(r)
            : html;
    };
    root.addEventListener("click", (e) => {
        if (
            !ValynkDelegation.isChild() &&
            e.target.closest("[data-print-report]")
        )
            window.print();
    });
})();
function enrolmentGate(r, child, intake, orders, bookings) {
    return !!(
        r &&
        child &&
        intake &&
        child.id === r.child &&
        intake.program === r.program &&
        demoReportAllowed(r, orders) &&
        intake.active &&
        intake.published &&
        intake.ready &&
        !intake.reviewRequired &&
        intake.capacity >
            bookings.filter(
                (b) =>
                    b.intake === intake.id &&
                    ["reserved", "confirmed-demo"].includes(b.status),
            ).length &&
        !bookings.some(
            (b) =>
                b.child === r.child &&
                b.intake === intake.id &&
                ["reserved", "confirmed-demo"].includes(b.status),
        )
    );
}
(() => {
    const root = document.querySelector("#va");
    let draft = null,
        bookings = [];
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    function context(report, id) {
        const r = ValynkAssessment.records().find((x) => x.id === report),
            child = ValynkChildren.profiles().find((x) => x.id === r?.child),
            intake = DEMO_INTAKES.find((x) => x.id === id);
        if (!r || !child || !intake) return null;
        const b = new Date(child.dob + "T00:00:00"),
            n = new Date();
        const age =
            n.getFullYear() -
            b.getFullYear() -
            (n.getMonth() < b.getMonth() ||
            (n.getMonth() === b.getMonth() && n.getDate() < b.getDate())
                ? 1
                : 0);
        const result = recommendDevelopment(
            r,
            analyseAssessment(ASSESSMENT_ITEMS[r.program], r.answers),
            age,
            DEMO_INTAKES,
        );
        return result.items.some((x) => x.id === id) &&
            enrolmentGate(r, child, intake, ValynkPayments.orders(), bookings)
            ? { r, child, intake }
            : null;
    }
    function render() {
        const c = draft && context(draft.report, draft.intake);
        return `<h1>Bookings & enrolment</h1><p>Sandbox only. No real seats, charges or subscription activation. Dates, venue, duration and fees are unapproved.</p>${c ? `<section class="va-card"><h2>${esc(VALYNK_PROGRAMS[c.r.program].name)}</h2><p>Child: ${esc(c.child.name)} · Intake: ${esc(c.intake.id)}</p><p>Illustrative delivery · Schedule and venue pending · Test fee KES 1000 (fictional)</p><label><input type="checkbox" id="en-consent"> I confirm this fictional enrolment request and understand it is not a real booking.</label><p><button data-en="reserve" class="va-primary">Reserve demonstration slot</button></p></section>` : '<p>Select an eligible candidate from an unlocked report.</p><button data-va="My Reports">My Reports</button>'}`;
    }
    function programs() {
        return `<h1>My Programs</h1><p>Confirmed demonstration enrolments only.</p>${
            bookings
                .filter(
                    (b) =>
                        b.status === "confirmed-demo" &&
                        ValynkChildren.profiles().some((p) => p.id === b.child),
                )
                .map(
                    (b) =>
                        `<section class="va-card"><h2>${esc(b.name)}</h2><p>${esc(VALYNK_PROGRAMS[b.program].name)} · ${esc(b.id)}</p><button class="va-primary" data-part-open="${esc(b.id)}">Open participation workspace</button></section>`,
                )
                .join("") || "<p>No confirmed demonstration enrolments.</p>"
        }<button data-va="Bookings">View bookings</button>`;
    }
    root.addEventListener("click", (e) => {
        const el = e.target.closest("[data-en]");
        if (!el) return;
        const action = el.dataset.en;
        if (action === "select") {
            if (!context(el.dataset.report, el.dataset.intake)) return;
            draft = { report: el.dataset.report, intake: el.dataset.intake };
            VALYNKAccount.go("Bookings");
            return;
        }
        if (action === "reserve") {
            const c = draft && context(draft.report, draft.intake);
            if (!c || !root.querySelector("#en-consent")?.checked) {
                alert("Confirm the demonstration consent and eligibility.");
                return;
            }
            bookings.push({
                id: "EN-" + crypto.randomUUID(),
                child: c.child.id,
                name: c.child.name,
                program: c.r.program,
                report: c.r.id,
                intake: c.intake.id,
                status: "reserved",
                amount: 1000,
            });
            draft = null;
        } else {
            const b = bookings.find((x) => x.id === el.dataset.id);
            if (!b || b.status !== "reserved") return;
            if (action === "cancel") b.status = "cancelled";
            if (action === "confirm") {
                const r = ValynkAssessment.records().find(
                    (x) => x.id === b.report,
                );
                if (
                    !ValynkChildren.profiles().some((p) => p.id === b.child) ||
                    !demoReportAllowed(r, ValynkPayments.orders())
                )
                    return;
                const receipt = ValynkPayments.programPayment(b);
                if (!receipt) return;
                b.status = "confirmed-demo";
                b.receipt = receipt;
            }
        }
        VALYNKAccount.refresh();
    });
    window.ValynkEnrolment = {
        render,
        programs,
        reset() {
            draft = null;
            bookings = [];
        },
        records() {
            return JSON.parse(JSON.stringify(bookings));
        },
    };
})();
/* Provisional nonclinical configurations; not approved curricula. */
const DEVELOPMENT_PATHWAYS = [
    {
        program: 0,
        tasks: [
            "Agree on one manageable objective together",
            "Try an age-appropriate practice activity",
            "Discuss what helped and what to adjust",
        ],
        guidance: "Agree on a small daily routine and observe prompting.",
        evidence: "Examples of independent routines and prompting",
        reviewRequired: false,
    },
    {
        program: 1,
        tasks: [
            "Explain a familiar learning task",
            "Try a short study routine with breaks",
            "Reflect on which learning strategy helped",
        ],
        guidance:
            "Use a short learning task and discuss which strategy helps; avoid grading the child.",
        evidence: "Examples of study strategies and learning barriers",
        reviewRequired: false,
    },
    {
        program: 2,
        tasks: [
            "List activities you enjoy",
            "Explore two age-appropriate learning pathways",
            "Discuss strengths and questions with a trusted adult",
        ],
        guidance:
            "Explore interests and pathways without requiring a career decision.",
        evidence: "Interest exploration and questions about pathways",
        reviewRequired: false,
    },
    {
        program: 3,
        tasks: [
            "Choose a preferred creative or practical activity",
            "Practise a small skill at a comfortable pace",
            "Reflect on effort and enjoyment",
        ],
        guidance:
            "Provide accessible materials and recognise effort rather than talent rankings.",
        evidence: "Practice reflections and access to opportunities",
        reviewRequired: false,
    },
    {
        program: 4,
        tasks: [
            "Practise listening during a shared conversation",
            "Make a shared decision in a familiar activity",
            "Reflect on cooperation and responsibility",
        ],
        guidance: "Model listening and shared decisions in a safe setting.",
        evidence: "Examples of cooperation and shared decisions",
        reviewRequired: false,
    },
    {
        program: 5,
        tasks: [
            "Discuss a safe online choice with a trusted adult",
            "Create a simple age-appropriate digital project",
            "Reflect on safe and balanced technology use",
        ],
        guidance:
            "Use supervised age-appropriate tools; avoid sharing personal information.",
        evidence: "Examples of safe digital choices and creative practice",
        reviewRequired: false,
    },
    {
        program: 6,
        tasks: [
            "Discuss accessibility needs with a trusted adult",
            "Prepare questions for a qualified professional",
            "Record preferred supports without attempting diagnosis",
        ],
        guidance:
            "Seek qualified guidance; do not use these activities as therapy.",
        evidence: "Professional review and accessibility observations",
        reviewRequired: true,
    },
];
function developmentPathway(i) {
    return DEVELOPMENT_PATHWAYS[i] || null;
}
function participationAllowed(b, profiles) {
    return (
        !!b &&
        b.status === "confirmed-demo" &&
        profiles.some((p) => p.id === b.child)
    );
}
function participationState(s) {
    return {
        activities: s.activities.filter(Boolean).length,
        total: s.activities.length,
        reviewRequested: !!s.reviewRequested,
    };
}
(() => {
    const root = document.querySelector("#va");
    let selected = null,
        tab = 0,
        states = new Map();
    const tabs = [
        "Overview",
        "Development Objectives",
        "Sessions & Schedule",
        "Learning Resources",
        "Activities & Assignments",
        "Coaching & Support",
        "Parent Guidance",
        "Progress & Milestones",
        "Completion & Next Steps",
    ];
    const guidance = [
        "Agree on a small daily routine and observe prompting.",
        "Discuss one learning task and a manageable next step.",
        "Explore interests without pressure to choose a career.",
        "Offer a low-pressure opportunity to practise a preferred activity.",
        "Practise listening and shared decisions.",
        "Agree on safe age-appropriate digital activities.",
        "Seek qualified guidance for persistent concerns.",
    ];
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    function current() {
        return ValynkEnrolment.records().find(
            (b) =>
                b.id === selected &&
                participationAllowed(b, ValynkChildren.profiles()),
        );
    }
    function state(b) {
        if (!states.has(b.id))
            states.set(b.id, {
                activities: [false, false, false],
                reviewRequested: false,
                supportRequested: false,
            });
        return states.get(b.id);
    }
    function render() {
        const b = current();
        if (!b)
            return '<h1>Program participation</h1><p>Select a confirmed demonstration enrolment.</p><button data-va="My Programs">My Programs</button>';
        const s = state(b),
            r = ValynkAssessment.records().find((x) => x.id === b.report),
            a = r
                ? analyseAssessment(ASSESSMENT_ITEMS[r.program], r.answers)
                : null,
            m = participationState(s);
        const config = developmentPathway(b.program),
            tasks = config.tasks;
        const panels = [
            `<h2>Welcome to your development journey</h2><p>Confirmed demonstration enrolment. ${m.activities}/${m.total} practice activities marked complete.</p><p>Next: review objectives and try a practice activity.</p>`,
            `<h2>Development objectives</h2>${a?.sufficient && a.goals.length ? "<ul>" + a.goals.map((g) => "<li>" + esc(g.label) + "</li>").join("") + "</ul>" : "<p>Agree objectives with the child and appropriate professional.</p>"}<p>Parent priorities, not verified outcomes.</p>`,
            `<h2>Sessions & schedule</h2><p>No approved session dates or attendance records. Delivery schedule pending.</p>`,
            `<h2>Learning resources</h2><p>Illustrative practice guide: ${config.guidance}</p><p>Approved curriculum and media not yet configured.</p>`,
            `<h2>Activities & assignments</h2>${tasks.map((t, i) => `<p><label><input type="checkbox" data-part-task="${i}" ${s.activities[i] ? "checked" : ""}> ${t}</label></p>`).join("")}<p>Parent-marked practice only; not assessed mastery.</p>`,
            `<h2>Coaching & support</h2><p>${s.supportRequested ? "Local demonstration support request recorded. No message sent." : "No assigned coach or live support connection."}</p><button data-part="support" ${s.supportRequested ? "disabled" : ""}>Request demonstration support</button>`,
            `<h2>Parent guidance</h2><p>${config.guidance}</p><p>Adapt to age and accessibility. Listen to the child and avoid pressure.</p>`,
            `<h2>Progress & milestones</h2><p>${m.activities} of ${m.total} practice activities marked complete.</p><progress max="${m.total}" value="${m.activities}"></progress><p>Suggested evidence: ${config.evidence}. Attendance, professional feedback and development outcomes not yet verified.</p>`,
            `<h2>Completion & next steps</h2><p>${s.reviewRequested ? "Local review request recorded; no professional review performed." : "Completion requires approved criteria and professional review."}</p><button data-part="review" ${s.reviewRequested || m.activities !== m.total ? "disabled" : ""}>Request demonstration review</button><p>Practice completion does not certify program completion.</p>`,
        ];
        return `<button data-va="My Programs">Back to My Programs</button><section class="va-card va-hero"><span>PROGRAM PARTICIPATION · DEMONSTRATION</span><h1>${esc(VALYNK_PROGRAMS[b.program].name)}</h1><p>${esc(b.name)} · ${esc(b.id)} · ${esc(b.intake)}</p></section><div class="part-tabs" role="group" aria-label="Participation modules">${tabs.map((t, i) => `<button data-part-tab="${i}" aria-pressed="${i === tab}">${t}</button>`).join("")}</div><section class="va-card">${panels[tab]}</section>`;
    }
    root.addEventListener("click", (e) => {
        const open = e.target.closest("[data-part-open]");
        if (open) {
            selected = open.dataset.partOpen;
            tab = 0;
            if (current()) VALYNKAccount.go("Participation");
            return;
        }
        const t = e.target.closest("[data-part-tab]");
        if (t && current()) {
            tab = Number(t.dataset.partTab);
            VALYNKAccount.refresh();
            return;
        }
        const action = e.target.closest("[data-part]");
        const b = current();
        if (!action || !b) return;
        const s = state(b);
        if (action.dataset.part === "support") s.supportRequested = true;
        if (action.dataset.part === "review" && s.activities.every(Boolean))
            s.reviewRequested = true;
        VALYNKAccount.refresh();
    });
    root.addEventListener("change", (e) => {
        const b = current();
        if (!b || !e.target.matches("[data-part-task]")) return;
        const s = state(b),
            i = Number(e.target.dataset.partTask);
        if (i >= 0 && i < 3) {
            s.activities[i] = e.target.checked;
            VALYNKAccount.refresh();
        }
    });
    window.ValynkParticipation = {
        render,
        shared(id) {
            const b = ValynkEnrolment.records().find(
                (x) =>
                    x.id === id &&
                    participationAllowed(x, ValynkChildren.profiles()),
            );
            return b ? state(b) : null;
        },
        reset() {
            selected = null;
            tab = 0;
            states.clear();
        },
    };
})();
function childAccess(g, b, profiles) {
    return (
        !!g &&
        g.active === true &&
        !!b &&
        b.status === "confirmed-demo" &&
        g.child === b.child &&
        g.enrolment === b.id &&
        profiles.some((p) => p.id === g.child)
    );
}
(() => {
    const root = document.querySelector("#va");
    let grants = [],
        learner = null,
        filter = "all";
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    const bookings = () => ValynkEnrolment.records();
    const profiles = () => ValynkChildren.profiles();
    const allowed = (g) =>
        !!g &&
        childAccess(
            g,
            bookings().find((b) => b.id === g.enrolment),
            profiles(),
        );
    function render() {
        return (
            `<h1>Child learning access</h1><p>Local role preview only. No invitation is sent or credential created.</p><div class="fd-metrics"><section class="fd-metric"><span>Active grants</span><strong>${grants.filter(allowed).length}</strong></section><section class="fd-metric"><span>Revoked grants</span><strong>${grants.filter((g) => !g.active).length}</strong></section></div><section class="va-card"><h2>Access register</h2><p>Each grant is restricted to one child and confirmed enrolment. Parents can preview or revoke access.</p></section>` +
            bookings()
                .filter(
                    (b) =>
                        b.status === "confirmed-demo" &&
                        profiles().some((p) => p.id === b.child),
                )
                .map((b) => {
                    const g = grants.find(
                        (g) => g.enrolment === b.id && allowed(g),
                    );
                    return `<section class="va-card"><h2>${esc(b.name)}</h2><p>${esc(VALYNK_PROGRAMS[b.program].name)}</p>${g ? `<p>Demo access enabled</p><button data-child-action="preview" data-id="${g.id}">Preview child workspace</button> <button data-child-action="revoke" data-id="${g.id}">Revoke access</button>` : `<button data-child-action="grant" data-id="${esc(b.id)}">Enable demonstration access</button>`}</section>`;
                })
                .join("") +
            `<section class="va-card"><h2>Access history</h2>${grants.map((g) => `<p>${esc(g.enrolment)} · ${g.active ? "Enabled" : "Revoked"} · ${esc(g.updated || "")}</p>`).join("") || "<p>No access history yet.</p>"}</section>`
        );
    }
    function childRender() {
        const g = grants.find((x) => x.id === learner);
        if (!allowed(g)) {
            learner = null;
            return '<h1>Access unavailable</h1><button data-child-action="exit">Return to parent demo</button>';
        }
        const b = bookings().find((x) => x.id === g.enrolment),
            s = ValynkParticipation.shared(b.id);
        return `<section class="va-card va-hero"><span>MY LEARNING · LOCAL DEMO</span><h1>${esc(b.name)}</h1><p>${esc(VALYNK_PROGRAMS[b.program].name)}</p></section><div class="child-learning-grid"><section class="va-card"><h2>My schedule</h2><p>No approved sessions configured.</p><h2>My resources</h2><p>${developmentPathway(b.program).guidance}</p></section><section class="va-card"><h2>My activities</h2>${developmentPathway(
            b.program,
        )
            .tasks.map(
                (t, i) =>
                    `<p><label><input type="checkbox" data-child-task="${i}" ${s.activities[i] ? "checked" : ""}> ${t}</label></p>`,
            )
            .join(
                "",
            )}<h2>My progress</h2><p>${s.activities.filter(Boolean).length}/3 activities marked complete. Not a mastery score.</p></section><section class="va-card"><h2>My support</h2><button data-child-action="support">Request demo support</button><p>${s.supportRequested ? "Local request recorded; no message sent." : "Ask a trusted adult for help if needed."}</p><h2>My feedback</h2><label>How was your practice? <select id="child-feedback"><option>Choose</option><option>Helpful</option><option>Difficult</option><option>Need help</option></select></label><button data-child-action="feedback">Save demo feedback</button><p>${esc(g.feedback || "")}</p></section></div><button data-child-action="exit">Exit child role preview</button>`;
    }
    root.addEventListener("click", (e) => {
        const a = e.target.closest("[data-child-action]");
        if (!a) return;
        const action = a.dataset.childAction;
        if (action === "exit") {
            learner = null;
            VALYNKAccount.go("Child Learning Access");
            return;
        }
        if (learner) {
            const g = grants.find((x) => x.id === learner);
            if (!allowed(g)) return;
            if (action === "support")
                ValynkParticipation.shared(g.enrolment).supportRequested = true;
            if (action === "feedback") {
                const v = root.querySelector("#child-feedback")?.value;
                if (["Helpful", "Difficult", "Need help"].includes(v))
                    g.feedback = v;
            }
            VALYNKAccount.refresh();
            return;
        }
        if (action === "grant") {
            const b = bookings().find((x) => x.id === a.dataset.id);
            if (
                b &&
                b.status === "confirmed-demo" &&
                profiles().some((p) => p.id === b.child) &&
                !grants.some((g) => g.enrolment === b.id && allowed(g))
            )
                grants.push({
                    id: crypto.randomUUID(),
                    child: b.child,
                    enrolment: b.id,
                    active: true,
                    updated: new Date().toISOString(),
                });
        } else {
            const g = grants.find((x) => x.id === a.dataset.id);
            if (!allowed(g)) return;
            if (action === "revoke") {
                g.active = false;
                g.updated = new Date().toISOString();
            }
            if (action === "preview") learner = g.id;
        }
        VALYNKAccount.refresh();
    });
    root.addEventListener("change", (e) => {
        if (!learner || !e.target.matches("[data-child-task]")) return;
        const g = grants.find((x) => x.id === learner),
            i = Number(e.target.dataset.childTask);
        if (allowed(g) && Number.isInteger(i) && i >= 0 && i < 3) {
            ValynkParticipation.shared(g.enrolment).activities[i] =
                e.target.checked;
            VALYNKAccount.refresh();
        }
    });
    window.ValynkDelegation = {
        render,
        childRender,
        feedbackFor(id) {
            return grants.filter((g) => g.enrolment === id && g.feedback).at(-1)
                ?.feedback;
        },
        isChild: () => !!learner,
        reset() {
            grants = [];
            learner = null;
        },
    };
})();
function compareProgress(a, b) {
    return Array.from({ length: 8 }, (_, i) => {
        const x = a[i],
            y = b[i];
        return Number.isInteger(x) &&
            Number.isInteger(y) &&
            x >= 0 &&
            x <= 3 &&
            y >= 0 &&
            y <= 3
            ? y === x
                ? "unchanged"
                : (i < 4 ? y > x : y < x)
                  ? "favourable reported change"
                  : "unfavourable reported change"
            : "not comparable";
    });
}
(() => {
    const root = document.querySelector("#va");
    let selected = "",
        notes = new Map();
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    const eligible = () =>
        ValynkEnrolment.records().filter((b) =>
            participationAllowed(b, ValynkChildren.profiles()),
        );
    function render() {
        const list = eligible(),
            b = list.find((x) => x.id === selected) || list[0];
        if (!b)
            return "<h1>Progress & feedback</h1><p>No confirmed demonstration enrolments.</p>";
        selected = b.id;
        const r = ValynkAssessment.records().find((x) => x.id === b.report),
            s = ValynkParticipation.shared(b.id),
            n = notes.get(b.id) || {
                observations: [],
                follow: null,
                history: [],
            };
        const items = r ? ASSESSMENT_ITEMS[r.program] : [];
        const a = r ? analyseAssessment(items, r.answers) : null;
        return `<h1>Progress & continuing development</h1><p>Local demonstration · participation is not mastery.</p><label>Development journey<select id="progress-select">${list.map((x) => `<option value="${esc(x.id)}" ${x.id === selected ? "selected" : ""}>${esc(x.name)} · ${esc(VALYNK_PROGRAMS[x.program].name)}</option>`).join("")}</select></label><div class="progress-grid"><section class="va-card"><h2>Participation</h2><p>${s.activities.filter(Boolean).length} of ${s.activities.length} activities marked complete.</p><progress max="${s.activities.length}" value="${s.activities.filter(Boolean).length}"></progress><p>Attendance and professional outcomes not verified.</p></section><section class="va-card"><h2>Baseline & objectives</h2><p>${esc(r?.id || "Baseline unavailable")}</p>${a ? "<ul>" + a.goals.map((g) => "<li>" + esc(g.label) + "</li>").join("") + "</ul>" : ""}<p>Parent-reported priorities.</p></section><section class="va-card"><h2>Parent observations</h2><label>Fictional observation<textarea id="progress-note" maxlength="500"></textarea></label><button data-progress="note">Save local observation</button><ul>${n.observations.map((x) => "<li>" + esc(x.date) + " · " + esc(x.text) + "</li>").join("")}</ul><h2>Learner reflection</h2><p>${esc(ValynkDelegation.feedbackFor(b.id) || "No shared practice feedback recorded.")}</p><h2>Professional feedback</h2><p>No verified professional observations or milestone decisions.</p></section>${
            r
                ? `<section class="va-card"><h2>Follow-up observations</h2><p>Repeat the same eight observation items. Comparison is descriptive, not validated outcome measurement.</p>${items
                      .slice(0, 8)
                      .map(
                          (t, i) =>
                              `<label>${esc(t)}<select data-progress-item="${i}">${["Never", "Sometimes", "Often", "Consistently", "Not sure / not applicable"].map((v, j) => `<option value="${j}" ${(n.follow?.[i] ?? 4) === j ? "selected" : ""}>${v}</option>`).join("")}</select></label>`,
                      )
                      .join(
                          "",
                      )}<button data-progress="follow">Save follow-up snapshot</button>${
                      n.follow
                          ? "<ul>" +
                            compareProgress(r.answers, n.follow)
                                .map(
                                    (v, i) =>
                                        "<li>" +
                                        esc(items[i]) +
                                        ": " +
                                        esc(v) +
                                        "</li>",
                                )
                                .join("") +
                            "</ul>"
                          : ""
                  }</section>`
                : ""
        }<section class="va-card"><h2>Follow-up history</h2><p>Parent-reported snapshots, not verified outcomes.</p>${
            n.history.length
                ? n.history
                      .slice()
                      .reverse()
                      .map(
                          (h) =>
                              `<details><summary>${esc(h.date)} · Follow-up</summary><ul>${compareProgress(
                                  r?.answers || {},
                                  h.answers,
                              )
                                  .map(
                                      (v, i) =>
                                          `<li>${esc(items[i])}: ${esc(v)}</li>`,
                                  )
                                  .join("")}</ul></details>`,
                      )
                      .join("")
                : "<p>No follow-up snapshots yet.</p>"
        }</section><section class="va-card"><h2>Development review & next steps</h2><p>${s.reviewRequested ? "Local participation review requested." : "No review requested."} No verified milestone or completion decision.</p><p>Discuss observations with an appropriate professional before selecting further support.</p><button data-va="My Programs">Return to My Programs</button></section></div>`;
    }
    root.addEventListener("change", (e) => {
        if (!ValynkDelegation.isChild() && e.target.id === "progress-select") {
            selected = e.target.value;
            VALYNKAccount.refresh();
        }
    });
    root.addEventListener("click", (e) => {
        const action = e.target.closest("[data-progress]");
        if (!action || ValynkDelegation.isChild()) return;
        const b = eligible().find((x) => x.id === selected);
        if (!b) return;
        const n = notes.get(b.id) || {
            observations: [],
            follow: null,
            history: [],
        };
        if (action.dataset.progress === "note") {
            const t = root.querySelector("#progress-note")?.value.trim();
            if (t)
                n.observations.push({
                    date: new Date().toISOString(),
                    text: t.slice(0, 500),
                });
        }
        if (action.dataset.progress === "follow") {
            const inputs = [...root.querySelectorAll("[data-progress-item]")];
            if (inputs.length === 8) {
                n.follow = inputs.map((x) => Number(x.value));
                n.history.push({
                    date: new Date().toISOString(),
                    answers: [...n.follow],
                });
            }
        }
        notes.set(b.id, n);
        VALYNKAccount.refresh();
    });
    window.ValynkProgress = {
        render,
        records() {
            return eligible().map((b) => ({
                enrolment: b.id,
                child: b.child,
                ...JSON.parse(
                    JSON.stringify(
                        notes.get(b.id) || {
                            observations: [],
                            follow: null,
                            history: [],
                        },
                    ),
                ),
            }));
        },
        reset() {
            selected = "";
            notes.clear();
        },
    };
})();
/* Read-only projection of existing demonstration records. No new financial obligations. */
window.ValynkDashboard = (() => {
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    const btn = (t, m) => `<button data-va="${esc(m)}">${esc(t)}</button>`;
    const money = (n) => "KES " + n.toLocaleString("en-KE");
    function snapshot() {
        const children = ValynkChildren.profiles(),
            ids = new Set(children.map((c) => c.id)),
            reports = ValynkAssessment.records().filter((r) =>
                ids.has(r.child),
            ),
            orders = ValynkPayments.orders(),
            bookings = ValynkEnrolment.records().filter((b) =>
                ids.has(b.child),
            ),
            confirmed = bookings.filter((b) => b.status === "confirmed-demo"),
            reserved = bookings.filter((b) => b.status === "reserved"),
            locked = reports.filter((r) => !demoReportAllowed(r, orders)),
            pending = orders.filter((o) => o.status === "pending"),
            covered = new Set(
                orders
                    .filter((o) => o.status === "verified-demo")
                    .flatMap((o) => o.children)
                    .filter((id) => ids.has(id)),
            );
        return {
            children,
            reports,
            orders,
            confirmed,
            reserved,
            locked,
            pending,
            covered,
        };
    }
    function render(program) {
        const s = snapshot(),
            metric = (label, value, note, target) =>
                `<section class="fd-metric"><span>${label}</span><strong>${value}</strong><small>${note}</small>${btn("View", target)}</section>`,
            panel = (title, body) =>
                `<section class="fd-panel"><h2>${title}</h2>${body}</section>`;
        return `<div class="fd"><div class="fd-heading"><div><h1>Family development overview</h1><p>Manage every development journey in one place.</p></div>${btn("Explore programs", "My Programs")}</div><section class="fd-hero va-hero"><div><small>CONTINUING DEVELOPMENT</small><h2>${program ? esc(program.name) : "One account. Every child. Lifelong growth."}</h2><p>${program ? "Choose a child to continue your selected program." : "Understand strengths, build capabilities and track progress."}</p></div><button class="va-primary" data-child="add">Add a child</button></section><div class="fd-metrics">${metric("Child profiles", s.children.length, "Authorised demo profiles", "My Children")}${metric("Confirmed enrolments", s.confirmed.length, "Demo bookings, not outcomes", "My Programs")}${metric("Assessments submitted", s.reports.length, `${s.locked.length} reports locked`, "My Reports")}${metric("Reserved bookings", s.reserved.length, "Awaiting confirmation", "Bookings")}</div><div class="fd-actions">${btn("Start assessment", "Assessments")}${btn("Open learning", "My Programs")}${btn("Track progress", "Progress & Feedback")}${btn("Refer a parent", "Referrals & Rewards")}</div><div class="fd-split">${panel("My children", s.children.length ? s.children.map((c) => `<div class="fd-line"><div><strong>${esc(c.name)}</strong><small>${s.reports.filter((r) => r.child === c.id).length} assessments · ${s.confirmed.filter((b) => b.child === c.id).length} enrolments</small></div><button data-child="assess" data-id="${esc(c.id)}">Assess</button></div>`).join("") : '<p>No child profiles yet. Add a child to begin.</p><button data-child="add">Add child profile</button>')}${panel("Priority actions", `<div class="fd-line"><span>${s.locked.length} locked reports</span>${btn("Review", "My Reports")}</div><div class="fd-line"><span>${s.reserved.length} reserved bookings</span>${btn("Review", "Bookings")}</div><div class="fd-line"><span>${s.pending.length} pending payment orders</span>${btn("Review", "Payments")}</div>`)}</div><div class="fd-split">${panel("Development journeys", s.confirmed.length ? s.confirmed.map((b) => `<div class="fd-line"><div><strong>${esc(VALYNK_PROGRAMS[b.program].name)}</strong><small>${esc(s.children.find((c) => c.id === b.child)?.name)} · Confirmed demo</small></div><button data-part-open="${esc(b.id)}">Open</button></div>`).join("") : "<p>No confirmed enrolments yet.</p>" + btn("View programs", "My Programs"))}${panel("Upcoming activities", "<p>No dated sessions configured in this prototype. Confirmed enrolment does not establish a schedule.</p>" + btn("View bookings", "Bookings"))}</div><div class="fd-split">${panel("Subscription & payments", `<div class="fd-line"><span>Profiles with demo verification</span><strong>${s.covered.size}</strong></div><div class="fd-line"><span>Pending payment orders</span><strong>${money(s.pending.reduce((a, o) => a + o.amount, 0))}</strong></div><p>No live subscription or payment processing.</p>${btn("Subscription", "Subscription")} ${btn("Transactions", "Payments")}`)}${panel("Referrals & rewards", "<p>Share VALYNK and earn eligible discounts or cash commissions when the rewards module is enabled.</p><small>Balances and referral tracking are not yet available. No reward obligation is created.</small><div>" + btn("Referrals & Rewards", "Referrals & Rewards") + "</div>")}</div>${panel("Notifications & support", btn("Notifications", "Notifications") + " " + btn("Help & Support", "Help & Support"))}</div>`;
    }
    return { render, snapshot };
})();
function financeTotals(orders) {
    return {
        verified: orders
            .filter((o) => o.status === "verified-demo")
            .reduce((n, o) => n + o.amount, 0),
        pending: orders
            .filter((o) => o.status === "pending")
            .reduce((n, o) => n + o.amount, 0),
    };
}
function financeCoverage(orders) {
    return [
        ...new Set(
            orders
                .filter(
                    (o) =>
                        o.status === "verified-demo" &&
                        (!o.kind || o.kind === "subscription"),
                )
                .flatMap((o) => o.children),
        ),
    ];
}
(() => {
    const root = document.querySelector("#va");
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    const orders = () => ValynkPayments.orders();
    const covered = () => financeCoverage(orders());
    const demoReportFee = 50;
    function validQuote(q) {
        if (q.kind === "report") {
            const r = ValynkAssessment.records().find((x) => x.id === q.report);
            return (
                !!r &&
                q.children.length === 1 &&
                q.children[0] === r.child &&
                covered().includes(r.child) &&
                q.price === demoReportFee &&
                !orders().some(
                    (o) =>
                        o.report === r.id &&
                        ["pending", "verified-demo"].includes(o.status),
                )
            );
        }
        return coveragePrice(q.children.length) === q.price;
    }
    function coverage() {
        return `<section class="va-card"><h2>Verified demonstration coverage</h2><p>${covered().length} children · No live subscription or renewal date.</p><p>${
            ValynkChildren.profiles()
                .filter((p) => covered().includes(p.id))
                .map((p) => esc(p.name))
                .join(", ") || "No covered children"
        }</p><p>Returning covered beneficiaries can test a separate report purchase (fictional KES 50).</p></section>`;
    }
    function summary() {
        const o = orders(),
            t = financeTotals(o);
        return `<div class="va-grid"><section class="va-card"><h2>Verified demo payments</h2><strong>KES ${t.verified}</strong></section><section class="va-card"><h2>Pending orders</h2><strong>KES ${t.pending}</strong></section><section class="va-card"><h2>Credits & refunds</h2><p>Not activated · policy pending</p></section></div><section class="va-card"><h2>Transaction statement</h2><label>Search reference or type <input id="finance-search" type="search"></label><div id="finance-register">${o.map((x) => `<p class="finance-row" data-finance-row>${esc(x.kind || "subscription")} · ${esc(x.id)} · KES ${x.amount} · ${esc(x.status)} ${x.receipt ? " · " + esc(x.receipt) : ""}</p>`).join("") || "<p>No transactions yet.</p>"}</div><button data-finance-print>Print statement</button><p>Simulation only. Verified cash is not recognised revenue.</p></section>`;
    }
    root.addEventListener("input", (e) => {
        if (e.target.id === "finance-search")
            root.querySelectorAll("[data-finance-row]").forEach(
                (r) =>
                    (r.hidden = !r.textContent
                        .toLowerCase()
                        .includes(e.target.value.toLowerCase())),
            );
    });
    root.addEventListener("click", (e) => {
        if (
            e.target.closest("[data-finance-print]") &&
            !ValynkDelegation.isChild()
        )
            window.print();
    });
    window.ValynkFinance = {
        summary,
        coverage,
        covered,
        validQuote,
        demoReportFee,
    };
})();
// Fictional referral simulator; never creates live attribution or money.
function rewardEligible(r, records) {
    return (
        r.purchase === "verified-demo" &&
        r.customer !== r.owner &&
        !r.sponsored &&
        !r.provider &&
        !records.some(
            (x) =>
                x !== r &&
                x.purchaseRef === r.purchaseRef &&
                x.status !== "rejected",
        )
    );
}
function rewardBalance(records, kind) {
    return records
        .filter((r) => r.kind === kind && r.status === "approved")
        .reduce((n, r) => n + r.amount, 0);
}
(() => {
    const root = document.querySelector("#va");
    let records = [],
        events = [],
        tab = 0,
        filter = "all",
        code = "";
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    const id = () =>
        globalThis.crypto?.randomUUID?.() ||
        Date.now() + "-" + Math.random().toString(36).slice(2);
    const tabs = [
        "Overview",
        "Share & invite",
        "Referral register",
        "Discount credits",
        "Cash commissions",
        "Payouts & statements",
        "Policy & support",
    ];
    const log = (r, action) =>
        events.push({ ref: r.id, action, date: new Date().toISOString() });
    const money = (n) => "KES " + n.toLocaleString();
    function render() {
        if (!code) code = "DEMO-" + id().slice(0, 8);
        let b = "";
        const rows = records.filter(
            (r) => filter === "all" || r.status === filter,
        );
        const list = (rs) =>
            rs
                .map(
                    (r) =>
                        `<section class="va-card"><strong>${esc(r.id)}</strong><p>${esc(r.customer)} · ${esc(r.kind)} · ${esc(r.status)} · ${money(r.amount)}</p>${r.status === "pending" ? `<button data-rw="approve" data-id="${r.id}">Simulate approval</button>` : ""}${["pending", "approved", "reserved"].includes(r.status) ? `<button data-rw="reverse" data-id="${r.id}">Simulate refund reversal</button>` : ""}</section>`,
                )
                .join("") || "<p>No demonstration records.</p>";
        if (tab === 0)
            b = `<div class="rw-grid">${[
                ["Referrals", records.length],
                [
                    "Pending review",
                    records.filter((r) => r.status === "pending").length,
                ],
                [
                    "Available discount credits",
                    money(rewardBalance(records, "credit")),
                ],
                [
                    "Available cash commissions",
                    money(rewardBalance(records, "cash")),
                ],
            ]
                .map(
                    ([k, v]) =>
                        `<section class="va-card"><h2>${k}</h2><strong>${v}</strong></section>`,
                )
                .join(
                    "",
                )}</div><section class="va-card"><h2>Refer a family. Support development.</h2><p>Choose discount credits or cash commission after a qualifying verified purchase and approval. Registration alone earns nothing.</p><button data-rw-tab="1">Share referral</button> <button data-rw-tab="2">Manage referrals</button></section>`;
        if (tab === 1)
            b = `<section class="va-card"><h2>Your demonstration referral link</h2><label>Inactive example link<input readonly value="https://example.invalid/valynk/ref/${esc(code)}"></label><p>This link cannot register customers. Live link, QR and sharing require server-issued attribution.</p><button data-rw="copy">Copy example link</button><p id="rw-copy" role="status"></p></section>`;
        if (tab === 2)
            b = `<section class="va-card"><h2>Simulate qualifying purchase</h2><form id="rw-form"><div class="rw-grid"><label>Fictional customer reference<input name="customer" required maxlength="40"></label><label>Purchase reference<input name="purchase" required maxlength="40"></label><label>Reward preference<select name="kind"><option value="credit">Discount credit</option><option value="cash">Cash commission</option></select></label><label>Purchase status<select name="status"><option value="verified-demo">Verified demonstration purchase</option><option value="registered">Registration only</option></select></label></div><label><input type="checkbox" name="sponsored"> Restricted sponsorship</label><label><input type="checkbox" name="provider"> Already attributed to provider</label><p>Fictional flat KES 100 reward; not an approved rate. Use SELF to test self-referral rejection.</p><button class="va-primary">Add demonstration referral</button></form></section><section class="va-card"><label>Filter status<select id="rw-filter">${["all", "pending", "approved", "rejected", "reserved", "reversed"].map((x) => `<option ${filter === x ? "selected" : ""}>${x}</option>`).join("")}</select></label></section>${list(rows)}`;
        if (tab === 3 || tab === 4) {
            const kind = tab === 3 ? "credit" : "cash";
            b = `<section class="va-card"><h2>Available ${kind === "credit" ? "discount credits" : "cash commissions"}</h2><strong>${money(rewardBalance(records, kind))}</strong><p>${kind === "credit" ? "Redemption is not connected to checkout." : "Request a simulated payout reservation; no money is sent."}</p>${kind === "cash" ? '<button data-rw="reserve">Reserve available cash for demo payout</button>' : ""}</section>${list(records.filter((r) => r.kind === kind))}`;
        }
        if (tab === 5)
            b = `<section class="va-card"><h2>Reserved payout amount</h2><strong>${money(records.filter((r) => r.kind === "cash" && r.status === "reserved").reduce((n, r) => n + r.amount, 0))}</strong><p>Settlement unavailable. Reserved amounts cannot be requested twice.</p></section><section class="va-card"><h2>Reward event statement</h2>${events.map((e) => `<p>${esc(e.ref)} · ${esc(e.action)} · ${esc(e.date)}</p>`).join("") || "<p>No events.</p>"}</section>`;
        if (tab === 6)
            b =
                '<section class="va-card"><h2>Referral policy</h2><p>No reward for registration alone, self-referrals, duplicate purchases or restricted sponsorship. Provider-attributed purchases are excluded in this simulator. Refunds reverse rewards. No recruitment fees or downline commissions.</p><p>Rates, eligibility, attribution windows, payout thresholds and tax treatment require approval. No customer names, contact details or child records should be entered.</p><button data-va="Help & Support">Help & support</button></section>';
        return `<h1>Referrals & Rewards</h1><p>Demonstration only · No live referrals or financial rewards.</p><div class="rw-tabs" role="group" aria-label="Reward windows">${tabs.map((t, i) => `<button data-rw-tab="${i}" aria-pressed="${i === tab}">${t}</button>`).join("")}</div>${b}`;
    }
    root.addEventListener("submit", (e) => {
        if (e.target.id !== "rw-form" || ValynkDelegation.isChild()) return;
        e.preventDefault();
        const f = new FormData(e.target),
            r = {
                id: "RF-" + id(),
                customer: String(f.get("customer")).trim().toUpperCase(),
                owner: "SELF",
                purchaseRef: String(f.get("purchase")).trim().toUpperCase(),
                purchase: f.get("status"),
                kind: f.get("kind"),
                sponsored: f.has("sponsored"),
                provider: f.has("provider"),
                amount: 100,
                status: "pending",
            };
        if (!r.customer || !r.purchaseRef) return;
        if (!rewardEligible(r, records)) {
            r.status = "rejected";
            r.amount = 0;
        }
        records.push(r);
        log(r, r.status);
        VALYNKAccount.refresh();
    });
    root.addEventListener("change", (e) => {
        if (e.target.id === "rw-filter" && !ValynkDelegation.isChild()) {
            filter = e.target.value;
            VALYNKAccount.refresh();
        }
    });
    root.addEventListener("click", async (e) => {
        if (ValynkDelegation.isChild()) return;
        const t = e.target.closest("[data-rw-tab]");
        if (t) {
            tab = Number(t.dataset.rwTab);
            VALYNKAccount.refresh();
            return;
        }
        const b = e.target.closest("[data-rw]");
        if (!b) return;
        const r = records.find((x) => x.id === b.dataset.id);
        switch (b.dataset.rw) {
            case "copy":
                try {
                    await navigator.clipboard.writeText(
                        "https://example.invalid/valynk/ref/" + code,
                    );
                    root.querySelector("#rw-copy").textContent =
                        "Example link copied.";
                } catch {
                    const n = root.querySelector("#rw-copy");
                    if (n) n.textContent = "Copy the link manually.";
                }
                return;
            case "approve":
                if (r?.status === "pending" && rewardEligible(r, records)) {
                    r.status = "approved";
                    log(r, "approved");
                }
                break;
            case "reverse":
                if (
                    r &&
                    ["pending", "approved", "reserved"].includes(r.status)
                ) {
                    r.status = "reversed";
                    log(r, "reversed");
                }
                break;
            case "reserve":
                records
                    .filter((x) => x.kind === "cash" && x.status === "approved")
                    .forEach((x) => {
                        x.status = "reserved";
                        log(x, "payout reserved");
                    });
                break;
        }
        VALYNKAccount.refresh();
    });
    window.ValynkRewards = {
        render,
        reset() {
            records = [];
            events = [];
            tab = 0;
            filter = "all";
            code = "";
        },
    };
})();
function careFilter(rows, category, unread, read) {
    return rows.filter(
        (r) =>
            (category === "all" || r.category === category) &&
            (!unread || !read.has(r.id)),
    );
}
(() => {
    const root = document.querySelector("#va");
    const esc = (s) =>
        String(s ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    let read = new Set(),
        category = "all",
        unread = false,
        tickets = [],
        prefs = { email: false, sms: false, marketing: false },
        name = "",
        tab = "tickets";
    const categories = [
        "Technical access",
        "Assessment & reports",
        "Program participation",
        "Payments & rewards",
        "General enquiry",
    ];
    const articles = [
        [
            "Account access",
            "Use your own account. Never share passwords or payment credentials.",
        ],
        ["Child learning", "Manage scoped access under Child Learning Access."],
        [
            "Payments",
            "Check the transaction register before requesting reconciliation.",
        ],
        [
            "Safeguarding",
            "For immediate danger contact local emergency services or a trusted adult. Do not submit sensitive safeguarding details in this demo.",
        ],
    ];
    function rows() {
        return [
            ...ValynkPayments.orders().map((o) => ({
                id: o.id + ":" + o.status,
                category: "Payments",
                title: "Payment " + o.status,
                detail: o.id + " · KES " + o.amount,
            })),
            ...ValynkEnrolment.records().map((b) => ({
                id: b.id + ":" + b.status,
                category: "Bookings",
                title: "Booking " + b.status,
                detail: b.id,
            })),
            ...tickets.map((t) => ({
                id: t.id,
                category: "Support",
                title: "Support draft saved",
                detail: t.id,
            })),
        ];
    }
    function notifications() {
        const all = rows(),
            list = careFilter(all, category, unread, read);
        return `<h1>Notifications</h1><p>In-app demonstration status updates only. No external messages sent.</p><section class="va-card"><div class="care-fields"><label>Category<select id="care-category">${["all", "Payments", "Bookings", "Support"].map((x) => `<option ${category === x ? "selected" : ""}>${x}</option>`).join("")}</select></label><label><input type="checkbox" id="care-unread" ${unread ? "checked" : ""}> Unread only</label></div><p>${all.filter((r) => !read.has(r.id)).length} unread · ${list.length} matching</p><button data-care="readall">Mark all as read</button></section>${list.map((r) => `<section class="va-card"><h2>${esc(r.title)}</h2><p>${esc(r.detail)} · ${read.has(r.id) ? "Read" : "Unread"}</p><button data-care="read" data-id="${esc(r.id)}">Mark as read</button></section>`).join("") || '<section class="va-card">No matching notifications.</section>'}`;
    }
    function settings() {
        return `<h1>Account Settings</h1><p>Session-only preferences. Use fictional information.</p><div class="care-grid"><section class="va-card"><h2>Account profile</h2><form id="care-profile"><label>Display name<input name="name" maxlength="80" value="${esc(name)}" required></label><button class="va-primary">Save demo profile</button></form></section><section class="va-card"><h2>Communication preferences</h2><form id="care-prefs">${Object.keys(
            prefs,
        )
            .map(
                (k) =>
                    `<label class="care-check"><input type="checkbox" name="${k}" ${prefs[k] ? "checked" : ""}> ${k === "marketing" ? "Optional promotional messages" : k === "email" ? "Email updates" : "SMS updates"}</label>`,
            )
            .join(
                "",
            )}<button class="va-primary">Save preferences</button></form><p>Essential service notices remain separate. No messages sent.</p></section><section class="va-card"><h2>Security & identity</h2><p>Password changes, MFA and session management require real authentication.</p></section><section class="va-card"><h2>Consent & privacy</h2><p>Manage declared guardian authority in child profiles. Legal consent history and data rights requests require verified identity.</p><button data-va="My Children">Child profiles</button> <button data-va="Help &amp; Support">Request assistance</button></section></div>`;
    }
    function support() {
        return `<h1>Help & Support</h1><p>Prepare support drafts. Do not enter real personal or safeguarding information.</p><section class="va-card care-tabs">${["tickets", "new", "knowledge"].map((k) => `<button data-care="tab" data-id="${k}" aria-pressed="${tab === k}">${{ tickets: "My tickets", new: "Create request", knowledge: "Knowledge base" }[k]}</button>`).join("")}</section>${tab === "new" ? `<section class="va-card"><form id="care-ticket"><div class="care-fields"><label>Category<select name="category">${categories.map((c) => `<option>${c}</option>`).join("")}</select></label><label>Subject<input name="subject" required maxlength="100"></label></div><label>Description<textarea name="body" required maxlength="500" rows="3"></textarea></label><button class="va-primary">Save support draft</button></form></section>` : tab === "knowledge" ? articles.map(([t, b]) => `<section class="va-card"><details><summary>${esc(t)}</summary><p>${esc(b)}</p></details></section>`).join("") : `<section class="va-card"><h2>${tickets.length} drafts · 0 submitted</h2><button data-care="tab" data-id="new">Create request</button></section>${tickets.map((t) => `<section class="va-card"><details><summary>${esc(t.subject)} · Draft</summary><p>${esc(t.id)} · ${esc(t.category)} · ${esc(t.date)}</p><p>${esc(t.body)}</p><button data-care="delete" data-id="${esc(t.id)}">Delete draft</button></details></section>`).join("")}`}<section class="va-card"><h2>Customer success & safeguarding</h2><p>Live case assignment, escalation, response times and proactive outreach are not connected. For immediate danger seek local emergency assistance.</p></section>`;
    }
    root.addEventListener("change", (e) => {
        if (ValynkDelegation.isChild()) return;
        if (e.target.id === "care-category") {
            category = e.target.value;
            VALYNKAccount.refresh();
        }
        if (e.target.id === "care-unread") {
            unread = e.target.checked;
            VALYNKAccount.refresh();
        }
    });
    root.addEventListener("click", (e) => {
        if (ValynkDelegation.isChild()) return;
        const b = e.target.closest("[data-care]");
        if (!b) return;
        const id = b.dataset.id;
        switch (b.dataset.care) {
            case "readall":
                rows().forEach((r) => read.add(r.id));
                break;
            case "read":
                if (rows().some((r) => r.id === id)) read.add(id);
                break;
            case "tab":
                if (["tickets", "new", "knowledge"].includes(id)) tab = id;
                break;
            case "delete":
                tickets = tickets.filter((t) => t.id !== id);
                break;
        }
        VALYNKAccount.refresh();
    });
    root.addEventListener("submit", (e) => {
        if (
            ValynkDelegation.isChild() ||
            !["care-profile", "care-prefs", "care-ticket"].includes(e.target.id)
        )
            return;
        e.preventDefault();
        const f = new FormData(e.target);
        if (e.target.id === "care-profile") {
            name = String(f.get("name")).trim().slice(0, 80);
        } else if (e.target.id === "care-prefs") {
            Object.keys(prefs).forEach((k) => (prefs[k] = f.has(k)));
        } else {
            const subject = String(f.get("subject")).trim(),
                body = String(f.get("body")).trim();
            if (!subject || !body || !categories.includes(f.get("category")))
                return;
            tickets.push({
                id: "SUP-" + (crypto.randomUUID?.() || Date.now()),
                category: f.get("category"),
                subject: subject.slice(0, 100),
                body: body.slice(0, 500),
                date: new Date().toISOString(),
            });
            tab = "tickets";
        }
        VALYNKAccount.refresh();
    });
    window.ValynkCare = {
        notifications,
        settings,
        support,
        reset() {
            read = new Set();
            category = "all";
            unread = false;
            tickets = [];
            prefs = { email: false, sms: false, marketing: false };
            name = "";
            tab = "tickets";
        },
    };
})();
// Local integrity diagnostics; not an authentication or authorization service.
function governanceAudit(profiles, reports, bookings, orders) {
    const ids = new Set(profiles.map((p) => p.id));
    const unique = (a) => new Set(a.map((x) => x.id)).size === a.length;
    return [
        [
            "Unique record identifiers",
            [profiles, reports, bookings, orders].every(unique),
        ],
        [
            "Assessment beneficiary exists",
            reports.every((r) => ids.has(r.child)),
        ],
        [
            "Booking matches assessment",
            bookings.every(
                (b) =>
                    ids.has(b.child) &&
                    reports.some(
                        (r) =>
                            r.id === b.report &&
                            r.child === b.child &&
                            r.program === b.program,
                    ),
            ),
        ],
        [
            "Order beneficiaries exist",
            orders.every(
                (o) =>
                    Array.isArray(o.children) &&
                    o.children.length > 0 &&
                    o.children.every((id) => ids.has(id)),
            ),
        ],
        [
            "Report orders match beneficiary",
            orders.every(
                (o) =>
                    !o.report ||
                    reports.some(
                        (r) =>
                            r.id === o.report && o.children.includes(r.child),
                    ),
            ),
        ],
        [
            "Confirmed bookings have verified payment",
            bookings.every(
                (b) =>
                    b.status !== "confirmed-demo" ||
                    orders.some(
                        (o) =>
                            o.booking === b.id &&
                            o.kind === "program" &&
                            o.status === "verified-demo" &&
                            o.amount === b.amount &&
                            o.children.includes(b.child),
                    ),
            ),
        ],
        [
            "Verified payments have receipts",
            orders.every((o) => o.status !== "verified-demo" || !!o.receipt),
        ],
        [
            "No duplicate verified booking payments",
            unique(
                orders
                    .filter((o) => o.booking && o.status === "verified-demo")
                    .map((o) => ({ id: o.booking })),
            ),
        ],
    ];
}
function governancePermission(role, action, scope) {
    if (role === "child")
        return (
            scope === true &&
            ["learning", "feedback", "support"].includes(action)
        );
    if (role === "guardian")
        return (
            scope === true &&
            [
                "learning",
                "feedback",
                "support",
                "profile",
                "report",
                "payment",
                "referral",
            ].includes(action)
        );
    return false;
}
(() => {
    const root = document.querySelector("#va");
    function render() {
        const a = governanceAudit(
            ValynkChildren.profiles(),
            ValynkAssessment.records(),
            ValynkEnrolment.records(),
            ValynkPayments.orders(),
        );
        return `<section class="va-card"><h2>Governance & safeguarding</h2><p>Local demonstration diagnostics only. Passing checks do not establish legal authority, security or regulatory compliance.</p><h3>Record integrity · ${a.filter((x) => x[1]).length}/${a.length} checks satisfied</h3>${a.map(([n, ok]) => `<p>${ok ? "✓" : "⚠"} ${n} — ${ok ? "Satisfied" : "Review required"}</p>`).join("")}<details><summary>Permission boundaries</summary><p>Guardian: scoped beneficiary management, subject to verified authority and confidentiality. Child: own delegated learning, feedback and support only. Financial approval and restricted safeguarding cases require separately authorised staff.</p></details><details><summary>Safeguarding and privacy</summary><p>Do not enter real child information in this prototype. For safeguarding concerns, contact an appropriate trusted adult or qualified safeguarding professional; in immediate danger contact local emergency services. Ordinary support drafts are not a confidential safeguarding channel.</p><p>Production requires verified guardian authority, age-appropriate assent, restricted case routing, retention rules and auditable access decisions.</p></details></section>`;
    }
    window.ValynkGovernance = { render };
})();
(() => {
    const main = document.querySelector("#main"),
        root = document.querySelector("#va");
    let program = null,
        active = "Overview";
    const modules = [
        "Overview",
        "My Children",
        "Child Learning Access",
        "My Personal Development",
        "My Programs",
        "Assessments",
        "My Reports",
        "Bookings",
        "Participation",
        "Progress & Feedback",
        "Subscription",
        "Payments",
        "Referrals & Rewards",
        "Notifications",
        "Account Settings",
        "Help & Support",
    ];
    const details = {
        "My Programs":
            "No enrolled programs. Programs appear after verified enrolment.",
        Assessments:
            "No submitted assessments. Select a child and program to begin when Step 04/05 is available.",
        "My Reports":
            "No reports yet. Reports require a completed assessment and applicable entitlement.",
        Bookings:
            "No bookings. Booking becomes available after eligibility and entitlement checks.",
        "Progress & Feedback":
            "No active development journeys. Progress is tracked separately for each beneficiary.",
        Subscription:
            "No active subscription. Coverage and pricing will be connected in Step 07.",
        Payments: "No transactions. Verified payment integration is pending.",
        Notifications: "No notifications. Live delivery is pending.",
        "Account Settings":
            "Shared identity, security, consent and communication preferences require backend integration.",
        "Help & Support":
            "Support requests will connect to the shared support service.",
    };
    const labels = { Payments: "Payments & Statements" };
    const esc = (s) =>
        String(s).replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[c],
        );
    const btn = (label, target, primary = false) =>
        `<button type="button" data-va="${esc(target)}" ${primary ? 'class="va-primary"' : ""}>${esc(label)}</button>`;
    function render() {
        if (ValynkDelegation.isChild()) {
            root.innerHTML =
                '<div class="va-demo">Child role preview — not authenticated</div><section class="va-body">' +
                ValynkDelegation.childRender() +
                "</section>";
            return;
        }
        const context = program
            ? `<div class="va-card va-hero"><span>CONTINUE YOUR DEVELOPMENT JOURNEY</span><h2>${esc(program.name)}</h2><p>Select or add a child to prepare for the assessment.</p>${btn("Continue to My Children", "My Children", true)}</div>`
            : "";
        let body = "";
        if (active === "Overview") {
            body = ValynkDashboard.render(program);
        } else if (active === "My Children") {
            body = window.ValynkChildren.render(esc, program);
        } else if (active === "My Personal Development") {
            body = `<h1>My Personal Development</h1><p>Your own support is separate from your children's records.</p><div class="va-grid">${["Masterclasses", "Webinars", "Specialised Private Support"].map((x) => `<section class="va-card"><h2>${x}</h2><p>Personal support catalogue integration pending.</p><span class="va-tag">Not yet available for booking</span></section>`).join("")}</div>`;
        } else if (active === "Child Learning Access") {
            body = ValynkDelegation.render();
        } else if (active === "Progress & Feedback") {
            body = ValynkProgress.render();
        } else if (active === "Participation") {
            body = ValynkParticipation.render();
        } else if (active === "Bookings") {
            body = ValynkEnrolment.render();
        } else if (active === "My Programs") {
            body = ValynkEnrolment.programs();
        } else if (active === "Payments") {
            body = ValynkPayments.render();
        } else if (active === "Referrals & Rewards") {
            body = ValynkRewards.render();
        } else if (active === "Notifications") {
            body = ValynkCare.notifications();
        } else if (active === "Account Settings") {
            body = ValynkCare.settings() + ValynkGovernance.render();
        } else if (active === "Help & Support") {
            body = ValynkCare.support();
        } else if (active === "Subscription") {
            body = window.ValynkSubscription.render();
        } else if (active === "My Reports") {
            body = window.ValynkReports.render();
        } else if (active === "Assessments") {
            body = window.ValynkAssessment.render(program);
        } else {
            body = `<h1>${esc(active)}</h1><section class="va-card"><span class="va-tag">ACCOUNT MODULE · INTEGRATION PENDING</span><p>${esc(details[active] || "Not yet available.")}</p>${btn("Return to overview", "Overview")}</section>`;
        }
        root.innerHTML = `<div class="va-top"><button type="button" data-va="menu" aria-label="Open account navigation" aria-expanded="false" aria-controls="va-navigation">☰ Menu</button><span>Personal & Family Account</span><a href="${root.dataset.exit}">Exit demo</a> ${btn("Reset demo", "signout")}</div><div class="va-layout"><button class="va-backdrop" data-va="close-menu" aria-label="Close navigation" hidden></button><nav id="va-navigation" class="va-nav" aria-label="Account navigation"><div class="va-brand"><img src="/images/valynk-marketing-logo.webp" alt="VALYNK"><small>PERSONAL & FAMILY</small></div>${modules.map((m, i) => `${[0, 4, 10, 13].includes(i) ? `<small class="va-group">${{ 0: "FAMILY", 4: "DEVELOPMENT", 10: "COMMERCIAL", 13: "ACCOUNT" }[i]}</small>` : ""}<button data-va="${m}" ${m === active ? 'aria-current="page"' : ""}>${labels[m] || m}</button>`).join("")}</nav><section class="va-body" tabindex="-1"><div class="va-demo">Demo only. Use fictional details. Reloading clears all entries.</div>${body}</section></div>`;
        root.querySelector(".va-body").focus();
    }
    root.addEventListener("click", (e) => {
        const b = e.target.closest("[data-va]");
        if (!b || ValynkDelegation.isChild()) return;
        const n = b.dataset.va;
        if (n === "menu" || n === "close-menu") {
            const nav = root.querySelector(".va-nav"),
                open = n === "menu" && !nav.classList.contains("open");
            nav.classList.toggle("open", open);
            root.querySelector(".va-backdrop").hidden = !open;
            root.querySelector("[data-va=menu]").setAttribute(
                "aria-expanded",
                String(open),
            );
            (open
                ? nav.querySelector("button")
                : root.querySelector("[data-va=menu]")
            ).focus();
            return;
        }
        if (n === "signout") {
            window.location.reload();
            return;
        }
        active = n;
        render();
    });
    root.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && root.querySelector(".va-nav.open"))
            root.querySelector("[data-va=close-menu]").click();
    });
    root.addEventListener("change", (e) => {
        if (e.target.id === "va-program")
            program = VALYNK_PROGRAMS[Number(e.target.value)];
    });
    window.VALYNKAccount = {
        refresh: render,
        go(module) {
            if (ValynkDelegation.isChild()) return;
            active = module;
            render();
        },
        open(p) {
            program = p;
            active = "Overview";
            main.hidden = true;
            root.hidden = false;
            render();
            window.scrollTo(0, 0);
        },
    };
})();
(() => {
    const root = document.querySelector("#va"),
        esc = (s) =>
            String(s ?? "").replace(
                /[&<>"']/g,
                (c) =>
                    ({
                        "&": "&amp;",
                        "<": "&lt;",
                        ">": "&gt;",
                        '"': "&quot;",
                        "'": "&#39;",
                    })[c],
            );
    let mode = "assessment",
        filter = "",
        query = "",
        status = "all";
    const ar = ValynkAssessment.render,
        rr = ValynkReports.render;
    const profiles = () => ValynkChildren.profiles(),
        records = () =>
            ValynkAssessment.records().filter((r) =>
                profiles().some((p) => p.id === r.child),
            ),
        allowed = (r) => demoReportAllowed(r, ValynkPayments.orders());
    function register(report) {
        const rs = records(),
            rows = rs.filter(
                (r) =>
                    (!filter || r.child === filter) &&
                    (!report ||
                        status === "all" ||
                        (status === "unlocked") === allowed(r)) &&
                    [
                        r.id,
                        VALYNK_PROGRAMS[r.program].name,
                        profiles().find((p) => p.id === r.child)?.name,
                    ]
                        .join(" ")
                        .toLowerCase()
                        .includes(query.toLowerCase()),
            );
        return `<section class="va-card am-register"><h2>${report ? "Report" : "Assessment"} register</h2><div class="am-metrics"><span>Submitted <strong>${rs.length}</strong></span><span>Unlocked <strong>${rs.filter(allowed).length}</strong></span><span>Locked <strong>${rs.filter((r) => !allowed(r)).length}</strong></span></div><div class="am-filters"><label>Child<select id="am-child"><option value="">All children</option>${profiles()
            .map(
                (p) =>
                    `<option value="${esc(p.id)}" ${filter === p.id ? "selected" : ""}>${esc(p.name)}</option>`,
            )
            .join(
                "",
            )}</select></label><label>Search<input id="am-search" value="${esc(query)}" placeholder="Program or reference"></label>${report ? `<label>Entitlement<select id="am-status">${["all", "locked", "unlocked"].map((s) => `<option ${status === s ? "selected" : ""}>${s}</option>`).join("")}</select></label>` : ""}<button data-am="filter">Apply filters</button></div><p>${rows.length} matching records</p><div class="am-rows">${rows.map((r) => `<article><div><strong>${esc(profiles().find((p) => p.id === r.child)?.name)}</strong><p>${esc(VALYNK_PROGRAMS[r.program].name)}</p><small>${esc(r.submittedAt?.slice(0, 10) || "Date unavailable")} · ${esc(r.instrumentVersion || "Version not recorded")}</small></div><div><span class="va-tag">${allowed(r) ? "Unlocked demo" : "Locked report"}</span><button data-am="open" data-id="${esc(r.id)}">View report</button></div></article>`).join("") || "<p>No matching records.</p>"}</div></section>`;
    }
    ValynkAssessment.render = function (p) {
        mode = "assessment";
        return ar(p) + register(false);
    };
    ValynkReports.render = function () {
        mode = "report";
        return register(true) + rr();
    };
    root.addEventListener("click", (e) => {
        const b = e.target.closest("[data-am]");
        if (!b || ValynkDelegation.isChild()) return;
        if (b.dataset.am === "filter") {
            filter = root.querySelector("#am-child").value;
            query = root.querySelector("#am-search").value;
            status = root.querySelector("#am-status")?.value || "all";
            VALYNKAccount.refresh();
        }
        if (
            b.dataset.am === "open" &&
            records().some((r) => r.id === b.dataset.id)
        ) {
            ValynkReports.select(b.dataset.id);
            VALYNKAccount.go("My Reports");
        }
    });
    const reset = ValynkAssessment.reset;
    ValynkAssessment.reset = function () {
        filter = "";
        query = "";
        status = "all";
        reset();
    };
})();
(() => {
    const root = document.querySelector("#va"),
        esc = (s) =>
            String(s ?? "").replace(
                /[&<>"']/g,
                (c) =>
                    ({
                        "&": "&amp;",
                        "<": "&lt;",
                        ">": "&gt;",
                        '"': "&quot;",
                        "'": "&#39;",
                    })[c],
            );
    let mode = "program",
        child = "",
        status = "all",
        query = "",
        tab = "enrolments";
    const oldB = ValynkEnrolment.render,
        oldP = ValynkEnrolment.programs,
        oldReset = ValynkEnrolment.reset;
    const profiles = () => ValynkChildren.profiles(),
        records = () =>
            ValynkEnrolment.records().filter((b) =>
                profiles().some((p) => p.id === b.child),
            );
    function filters() {
        return `<div class="pm-filters"><label>Child<select id="pm-child"><option value="">All children</option>${profiles()
            .map(
                (p) =>
                    `<option value="${esc(p.id)}" ${child === p.id ? "selected" : ""}>${esc(p.name)}</option>`,
            )
            .join(
                "",
            )}</select></label><label>Search<input id="pm-query" value="${esc(query)}" placeholder="Program or reference"></label><label>Status<select id="pm-status">${["all", "reserved", "confirmed-demo", "cancelled"].map((s) => `<option ${status === s ? "selected" : ""}>${s}</option>`).join("")}</select></label><button data-pm="filter">Apply filters</button></div>`;
    }
    function register() {
        const rs = records(),
            rows = rs.filter(
                (b) =>
                    (!child || b.child === child) &&
                    (status === "all" || b.status === status) &&
                    (mode !== "program" || b.status === "confirmed-demo") &&
                    [b.id, b.name, VALYNK_PROGRAMS[b.program].name]
                        .join(" ")
                        .toLowerCase()
                        .includes(query.toLowerCase()),
            );
        return `<section class="va-card"><h2>${mode === "program" ? "My enrolments" : "Booking register"}</h2><div class="pm-metrics">${["reserved", "confirmed-demo", "cancelled"].map((s) => `<span>${s} <strong>${rs.filter((b) => b.status === s).length}</strong></span>`).join("")}</div>${filters()}<p>${rows.length} matching records</p><div class="pm-grid">${rows.map((b) => `<article class="pm-item"><span class="va-tag">${esc(b.status)}</span><h3>${esc(VALYNK_PROGRAMS[b.program].name)}</h3><p>${esc(b.name)} · ${esc(b.id)}</p><p>Schedule not confirmed</p>${b.status === "confirmed-demo" ? `<button data-part-open="${esc(b.id)}">Open participation workspace</button>` : b.status === "reserved" ? `<button data-en="confirm" data-id="${esc(b.id)}">Simulate verified program payment</button> <button data-en="cancel" data-id="${esc(b.id)}">Cancel reservation</button>` : ""}</article>`).join("") || "<p>No matching records.</p>"}</div></section>`;
    }
    function catalogue() {
        return `<div class="pm-grid">${VALYNK_PROGRAMS.map((p, i) => `<article class="va-card pm-item"><span class="va-tag">VAL0${i + 1}</span><h2>${esc(p.name)}</h2><p>${esc(p.summary)}</p><button data-pm="detail" data-i="${i}">Explore program</button></article>`).join("")}</div>`;
    }
    ValynkEnrolment.programs = () => {
        mode = "program";
        return `<h1>My Programs</h1><p>Discover development pathways or manage confirmed demonstration enrolments.</p><div class="pm-tabs"><button data-pm="catalogue" aria-pressed="${tab === "catalogue"}">Program catalogue</button><button data-pm="enrolments" aria-pressed="${tab === "enrolments"}">My enrolments</button></div>${tab === "catalogue" ? catalogue() : register()}<button data-va="Bookings">View bookings</button>`;
    };
    ValynkEnrolment.render = () => {
        mode = "booking";
        return oldB() + register();
    };
    ValynkEnrolment.reset = () => {
        oldReset();
        child = "";
        status = "all";
        query = "";
        tab = "enrolments";
    };
    root.addEventListener("click", (e) => {
        const b = e.target.closest("[data-pm]");
        if (!b || ValynkDelegation.isChild()) return;
        const a = b.dataset.pm;
        if (a === "filter") {
            child = root.querySelector("#pm-child").value;
            status = root.querySelector("#pm-status").value;
            query = root.querySelector("#pm-query").value;
            VALYNKAccount.refresh();
        } else if (a === "catalogue" || a === "enrolments") {
            tab = a;
            VALYNKAccount.refresh();
        } else if (a === "detail") {
            const p = VALYNK_PROGRAMS[Number(b.dataset.i)];
            if (!p) return;
            const dlg = document.createElement("dialog");
            dlg.className = "pm-dialog";
            dlg.setAttribute("aria-label", p.name);
            dlg.innerHTML = `<h2>${esc(p.name)}</h2><p>${esc(p.summary)}</p><ul>${p.outcomes.map((x) => `<li>${esc(x)}</li>`).join("")}</ul><p>Assessment and eligibility review precede booking. No confirmed dates or fees.</p><div class="pm-tabs"><button data-pm-close>Close</button><button class="va-primary" data-pm-start>Start assessment</button></div>`;
            document.body.append(dlg);
            dlg.addEventListener("close", () => {
                dlg.remove();
                b.focus();
            });
            dlg.querySelector("[data-pm-close]").onclick = () => dlg.close();
            dlg.querySelector("[data-pm-start]").onclick = () => {
                dlg.close();
                VALYNKAccount.go("Assessments");
                const sel = root.querySelector("#as-program");
                if (sel) {
                    sel.value = b.dataset.i;
                    sel.dispatchEvent(new Event("change", { bubbles: true }));
                }
            };
            dlg.showModal();
        }
    });
})();
VALYNKAccount.open(null);
