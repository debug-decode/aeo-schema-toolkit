# Two-Repo Backup Workflow

---

## ✅ Scenario: Primary and Local Are Current (Preferred)
**Purpose:** Push updated primary to backup repo so both match.

### If backup repo already exists:
```bash
git push --mirror backup
```
✔ Full sync: overwrites backup to match primary (all branches, tags, refs).

### If backup repo does NOT exist yet:
```bash
# Add backup remote
git remote add backup https://github.com/YourUser/RepoB.git

# Push full mirror
git push --mirror backup
```
✔ Creates complete backup of primary.

---

## 📊 Visual Workflow (Mermaid)
```mermaid
graph TD
    A[Local & Primary Current] --> B{Backup Exists?}
    B -->|Yes| C[git push --mirror backup]
    B -->|No| D[git remote add backup ... <br/> git push --mirror backup]
    C --> E[Backup Matches Primary]
    D --> E
```

---

## 🔍 Other Backup Options

### Persistent Dual Remote Setup
**Purpose:** Always keep a backup remote connected.
```bash
git remote add backup https://github.com/YourUser/RepoB.git
git push --mirror backup
```
✔ Ideal if frequent backups are needed.

### Stateless Mirror Clone (Point-in-Time Clean Backup)
**Purpose:** Make a fresh mirror from primary each time.
```bash
rm -rf RepoA.git  # Remove old local mirror (local only)
git clone --mirror https://github.com/YourUser/RepoA.git
cd RepoA.git
git push --mirror https://github.com/YourUser/RepoB.git
```
✔ Avoids local clutter, guarantees clean sync.

---

## 📂 Repo Structure Recommendation
```
/ (root)
├── README.md
├── CHANGELOG.md
├── /docs
│    ├── backup-workflow.md
│    ├── roadmap.md
│    ├── testing-plan.md
│    └── test-data.md
```

---

## ✅ Optional Visual Alternative
If you want a PNG diagram instead of Mermaid:
```markdown
![Backup Workflow Diagram](backup-workflow.png)
```
