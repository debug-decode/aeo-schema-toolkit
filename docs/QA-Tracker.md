# 🔍 Lean QA Tracker – AEO Schema Toolkit
_Use this doc to track real-world functionality, bugs, and known gaps during dev/testing._

---

## ✅ Confirmed Working

- [x] Meta box displays in post editor
- [x] SEO tab saves/loads fields
- [x] JSON-LD outputs correctly for Article/Org
- [x] Max 3 schemas enforced via JS
- [x] Social tab pulls OG data as fallback

---

## ⚠️ Known Issues

| Issue | Description | Workaround | Priority |
|-------|-------------|------------|----------|
| FAQ Schema not saving | UI not built yet for Q&A pairs | Skip for now | High |
| OG preview image missing | Field value not used in frontend | Needs template update | Medium |
| Character count broken | JS crash in v1.0.7 | Rewrite logic | Low |

---

## ❌ Not Implemented

- LocalBusiness schema fields
- Review schema UI
- Real-time validation (URL/email/etc)
- Debug logging system
- Conflict detection (Yoast/RankMath)

---

## 🧪 Test Cases To Run

| Test | Status | Notes |
|------|--------|-------|
| Save/load SEO fields | ✅ | Working |
| JSON-LD appears in `<head>` | ✅ | Only on single post |
| Switch schema types | ⚠️ | Needs UI improvement |
| Preview JSON | ❌ | Button present, no logic yet |

---

## 🔄 Next Actions

- [ ] Fix OG image injection
- [ ] Build FAQ repeater fields
- [ ] Add character counters (JS)
- [ ] Re-enable debug mode
