<x-tests.app>
  <x-slot name="header">
    ヘッダー1
  </x-slot>
  コンポーネントテスト1

  <x-tests.card title="タイトル1" content="本文1" :message="$message" />
  <x-tests.card title="タイトル2" />
  <x-tests.card
    title="CSSを変更したい"
    class="!bg-blue-500 border-2 shadow-md w-1/4 p-2" />
</x-tests.app>