# Day 1 Notes — Setup aur PHP Basics

## Setup
- LocalWP = practice karne ki jagah (local computer pe WordPress chalana)
- VS Code = code likhne ka editor
- GitHub = code ka backup + portfolio (recruiters ko dikhane ke liye)
- WP_DEBUG true karne se errors screen pe aur `debug.log` file mein dikhte hain (sirf local pe, production pe kabhi nahi)

## echo vs var_dump
- `echo` sirf value print karta hai
- `var_dump` value + **data type** dono batata hai
- Debugging mein jab samajh na aaye variable mein kya hai, turant `var_dump` kar do

## Data types (var_dump output)
- `string(5) "Sonam"` → text, (5) = letters ki ginti
- `int(28)` → poora number
- `float(6.59999...)` → decimal number (binary storage ki wajah se exact 6.6 nahi dikhta, ye normal hai)
- `bool(true)` → true/false
- `array(2) {...}` → list of values
- `NULL` → khaali/kuch nahi

## Quotes ka farq
- Double quotes `" "` → andar variable chalta hai (`"Hello $naam"` → naam ki value dikhegi)
- Single quotes `' '` → variable nahi chalta, jaisa likha waisa hi dikhta hai (`'Hello $naam'` → "$naam" hi print hoga)

## Operators
- `$a = $a + 5` aur `$a += 5` — dono same kaam karte hain (shortcut)
- Har step pichli value ko **update/overwrite** karta hai

## PHP_EOL vs `<br>`
- `PHP_EOL` → sirf file/terminal output ke liye, **browser mein kaam nahi karta**
- `<br>` → browser (HTML) mein line break ke liye
- Page source mein dono dikhte hain, lekin browser render sirf `<br>` ko samajhta hai

## var_dump WordPress mein
- `get_post()`, `WP_Query` results, `$_POST` data — in sab ko `var_dump()` se check kar sakte hain
- Saath mein `die();` lagao taaki output clean dikhe
- Production site pe kabhi mat chhodna (security risk)

## Git/GitHub (aaj sirf itna)
- `git config user.name` / `user.email` → commit pe apna naam/email set karna
- Source Control panel (VS Code) → Stage (+) → Message likho → Commit → Sync Changes (push)
- Agar GitHub account switch karna ho: Account icon (bottom-left) → Sign Out → dobara Sign In
- `git commit --amend --author="..."` → pichla commit ka author naam fix karna (sirf last commit ke liye)
- `git push --force` → jab commit history badli ho, GitHub ko zabardasti update bhejna (sirf apne solo repo mein safe)

## Kal (Day 2)
PHP Arrays — WP_Query, ACF fields, hooks ke parameters sab arrays hote hain WordPress mein.
