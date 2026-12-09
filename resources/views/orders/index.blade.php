<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<title>Tasarım Desenleri - Sipariş Demo</title>
<style>
 body{font-family:Arial,Helvetica,sans-serif;background:#f4f6f8;margin:0;color:#222}
 .wrap{max-width:900px;margin:0 auto;padding:24px}
 h1{font-size:22px;margin:0 0 4px} .sub{color:#666;margin-bottom:18px;font-size:13px}
 .card{background:#fff;border-radius:8px;padding:18px;margin-bottom:18px;box-shadow:0 1px 3px rgba(0,0,0,.1)}
 label{display:block;font-size:13px;margin:8px 0 3px} input,select{width:100%;padding:7px;border:1px solid #bbb;border-radius:4px;box-sizing:border-box}
 .row{display:flex;gap:12px}.row>div{flex:1}
 button{margin-top:14px;background:#2563eb;color:#fff;border:0;padding:9px 18px;border-radius:4px;cursor:pointer}
 table{width:100%;border-collapse:collapse;font-size:13px} th,td{padding:7px;border-bottom:1px solid #e5e5e5;text-align:left}
 .ok{background:#dcfce7;color:#166534;padding:3px 8px;border-radius:10px;font-size:12px}
 .bad{background:#fee2e2;color:#991b1b;padding:3px 8px;border-radius:10px;font-size:12px}
 .flash{background:#dcfce7;border:1px solid #86efac;padding:10px;border-radius:4px;margin-bottom:14px;font-size:14px}
 .err{color:#b91c1c;font-size:12px}
</style>
</head>
<body><div class="wrap">
<h1>Sipariş Demo (Strategy + Factory + Observer + Repository)</h1>
<div class="sub">Toplam başarılı ciro: <b>{{ number_format($revenue, 2) }} TL</b></div>

@if(session('status'))<div class="flash">{{ session('status') }}</div>@endif

<div class="card">
<form method="POST" action="{{ route('orders.store') }}">
 @csrf
 <div class="row">
  <div><label>Ad Soyad</label><input name="customer_name" value="{{ old('customer_name') }}"><span class="err">{{ $errors->first('customer_name') }}</span></div>
  <div><label>E-posta</label><input name="customer_email" value="{{ old('customer_email') }}"><span class="err">{{ $errors->first('customer_email') }}</span></div>
 </div>
 <div class="row">
  <div><label>Tutar (TL)</label><input name="amount" value="{{ old('amount') }}"><span class="err">{{ $errors->first('amount') }}</span></div>
  <div><label>Ödeme Yöntemi (Strategy)</label>
   <select name="payment_method">@foreach($methods as $m)<option value="{{ $m->value }}">{{ $m->label() }}</option>@endforeach</select></div>
  <div><label>Bildirim Kanalı (Factory)</label>
   <select name="notification_channel">@foreach($channels as $c)<option value="{{ $c->value }}">{{ $c->label() }}</option>@endforeach</select></div>
 </div>
 <button>Siparişi Oluştur</button>
</form>
</div>

<div class="card">
<table>
 <tr><th>#</th><th>Müşteri</th><th>Tutar</th><th>Komisyon</th><th>Ödeme</th><th>Bildirim</th><th>İşlem No</th><th>Durum</th></tr>
 @forelse($orders as $o)
 <tr><td>{{ $o->id }}</td><td>{{ $o->customer_name }}</td><td>{{ number_format($o->amount,2) }}</td><td>{{ number_format($o->fee,2) }}</td>
  <td>{{ $o->payment_method->label() }}</td><td>{{ $o->notification_channel->label() }}</td><td>{{ $o->transaction_id ?? '-' }}</td>
  <td><span class="{{ $o->status->value==='paid' ? 'ok':'bad' }}">{{ $o->status->value==='paid' ? 'Ödendi':'Ödeme başarısız' }}</span></td></tr>
 @empty<tr><td colspan="8">Henüz sipariş yok.</td></tr>@endforelse
</table>
</div>
</div></body></html>
