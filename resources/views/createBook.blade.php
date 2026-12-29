<x-dashboard>

        <x-form.formcard  action="/dashboard/books" method="POST" class="mx-auto mt-10" enctype="multipart/form-data">
            @csrf

  <x-form.input name="title" id="title" placeholder="عنوان الكتاب"  >عنوان الكتاب</x-form.input>
            <x-form.input name="category" id="category" placeholder="الفئة">الفئة</x-form.input>
            <x-form.input name="author" id="author" placeholder="المؤلف">المؤلف</x-form.input>
            <x-form.input name="description" id="description" :text_area="true" cols="41" rows="5">الوصف</x-form.input>
            <x-form.input name="total_copies" id="total_copies" type="number" placeholder="عدد النسخ الكلي">عدد النسخ الكلي</x-form.input>
            <x-form.input name="price" id="price" type="number" placeholder="السعر">السعر</x-form.input>
            <x-form.input name="image" id="image" type="file" placeholder="اختار الصورة" accept="image/*">صورة الغلاف</x-form.input>
            <x-form.button>إضافةالكتاب</x-form.button>
        </x-form.formcard>

</x-dashboard>
