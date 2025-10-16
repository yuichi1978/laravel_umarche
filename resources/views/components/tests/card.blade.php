@props([
  'title',
  'message' => '初期値です。',
  'content' => '本文初期値です',
])

<div {{ $attributes->class([
  'border-2 shadow-md w-1/4 p-2 bg-red-500' // デフォルト背景色も明示
  ]) }}>
  <div class="font-bold">{{ $title }}</div>
  <div class="my-2">画像</div>
  <div class="text-gray-700">{{ $content }}</div>
  <div class="text-sm text-gray-500">{{ $message }}</div>
</div>