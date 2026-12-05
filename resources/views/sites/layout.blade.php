<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>AI Builds My Website</title>
<style>body{font:16px/1.5 system-ui,sans-serif;max-width:820px;margin:2rem auto;padding:0 1rem;color:#1a1a2e}
input,textarea{width:100%;padding:.55rem;margin:.25rem 0 .8rem;border:1px solid #ccc;border-radius:6px;font:inherit;box-sizing:border-box}
button{background:#4f46e5;color:#fff;border:0;padding:.6rem 1.1rem;border-radius:6px;cursor:pointer;font:inherit}
button.alt{background:#e5e7eb;color:#111}.card{border:1px solid #e5e7eb;border-radius:10px;padding:1rem;margin:1rem 0}
.err{background:#fee2e2;padding:.7rem;border-radius:6px}.ok{background:#dcfce7;padding:.7rem;border-radius:6px}
.warn{background:#fef9c3;padding:.7rem;border-radius:6px;margin:.4rem 0}label.r{display:block;font-weight:400}input[type=radio]{width:auto;margin-right:.4rem}</style></head><body>
@if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif
@if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
@yield('body')</body></html>
