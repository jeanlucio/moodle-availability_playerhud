# Changes

## [v1.7.0] — 2026-12-08

- New: a disabled item is marked as disabled in the item list of the restriction form. It stays in
  the list, since students who hold it still count it. Needs block_playerhud v1.12.0 or later; with
  an older block the list shows it unmarked.
- Changed: the item and class lists start on "Choose...", as in the grade restriction, so nothing is
  chosen until the teacher picks one. A restriction whose item or class no longer exists shows
  "Choose..." and cannot be saved until another one is picked, instead of silently showing the
  first one of the list.
- Changed: new icon, an original drawing for the Player plugins.

## [v1.6.0] — 2026-10-15

- Fix: saving a restriction again no longer drops its condition type. A course restore or a
  duplicated activity saves the whole restriction tree when it remaps an item, and the condition
  was then read back as malformed, so the restored activity was locked or opened for everyone.
  The upgrade restores the type on restrictions already saved without it.
- Fix: duplicating a restricted activity inside its own course keeps the item or character the
  restriction points at, instead of losing it.
- Fix: item and character names with an ampersand or quotes no longer show as `&amp;` in the
  restriction form.
- Fix: the restriction form is styled on Moodle 4.5 and its hidden labels no longer show on
  screen. The item selector has its own label, the comparison selector is labelled
  "Comparison", and the quantity field is no longer called a minimum.
- Update: checking every activity of a course costs a fixed, small number of database queries
  instead of about five per restriction.
- Update: the condition reads PlayerHUD only through block_playerhud's read-only helpers instead
  of querying its tables. Requires block_playerhud v1.11.0 or later.

## [v1.5.1] — 2026-09-25

- Confirmed: tested and confirmed compatible with Moodle 5.3.

## [v1.5.0] — 2026-09-03

- Fix: the "owns item" restriction now recognises items granted through block_playerhud's item-quantity engine (drops with a quantity value, quest item rewards, trades). Previously an item held only through the new balance was invisible to the restriction, silently blocking access it should have allowed (or, for a negated restriction, allowing access it should have blocked). Revoked or spent inventory rows are no longer counted as still owned.
- Requires block_playerhud 2026090301 (v1.9.0) or later.

## [v1.4.2] — 2026-08-03

- Fix: restriction descriptions no longer render the level/quantity values unescaped, closing a stored XSS vector via a forged access restriction.
- Fix: the PlayerHUD block configuration is now read with a safe deserializer, preventing arbitrary object instantiation from a tampered block configuration.
- Fix: item and character-class restrictions are now scoped to the course's own PlayerHUD block, preventing a restriction from referencing or leaking data from another course.
- Fix: the "Student must not match the following" (negated) restriction now correctly inverts the result and its description, instead of behaving identically to the non-negated restriction.
- Fix: item and character-class restrictions now correctly follow their referenced item/class when a course is backed up and restored, instead of silently pointing at the original course.

## [v1.4.1] — 2026-06-09

- Fix: pass explicit context to `format_string()` in `get_description()` to avoid `$PAGE->context` notice when condition descriptions are loaded outside a fully initialised page context.

## [v1.4.0] — 2026-05-15

- New: "Gamification Enabled" condition — restricts access to students with gamification active in the PlayerHUD block.

## [v1.3.3] — 2026-05-13

- Update: plugin icon.

## [v1.3.2] — 2026-04-28

- Initial stable release with Moodle Plugin Directory approval.
