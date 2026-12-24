@php
    $selectedTags = old('tags', $project->exists ? $project->tags->pluck('id')->all() : []);
@endphp

<div class="field">
    <label for="title" class="field__label">Название кейса *</label>
    <input id="title" type="text" name="title" value="{{ old('title', $project->title) }}" required maxlength="180" class="field__input">
    @error('title')
        <span class="field__error">{{ $message }}</span>
    @enderror
</div>

<div class="field">
    <label for="description" class="field__label">Описание задачи и решения</label>
    <textarea id="description" name="description" class="field__textarea">{{ old('description', $project->description) }}</textarea>
    @error('description')
        <span class="field__error">{{ $message }}</span>
    @enderror
</div>

<div class="form-grid form-grid--3">
    <div class="field">
        <label for="room_type_id" class="field__label">Тип помещения</label>
        <select id="room_type_id" name="room_type_id" class="field__select">
            <option value="">Не выбран</option>
            @foreach ($roomTypes as $roomType)
                <option value="{{ $roomType->id }}" @selected((string) old('room_type_id', $project->room_type_id) === (string) $roomType->id)>
                    {{ $roomType->name }}
                </option>
            @endforeach
        </select>
        @error('room_type_id')
            <span class="field__error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="style_id" class="field__label">Стиль</label>
        <select id="style_id" name="style_id" class="field__select">
            <option value="">Не выбран</option>
            @foreach ($styles as $style)
                <option value="{{ $style->id }}" @selected((string) old('style_id', $project->style_id) === (string) $style->id)>
                    {{ $style->name }}
                </option>
            @endforeach
        </select>
        @error('style_id')
            <span class="field__error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="city_id" class="field__label">Город</label>
        <select id="city_id" name="city_id" class="field__select">
            <option value="">Не выбран</option>
            @foreach ($cities as $city)
                <option value="{{ $city->id }}" @selected((string) old('city_id', $project->city_id) === (string) $city->id)>
                    {{ $city->name }}
                </option>
            @endforeach
        </select>
        @error('city_id')
            <span class="field__error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-grid form-grid--3">
    <div class="field">
        <label for="area_m2" class="field__label">Площадь (м²)</label>
        <input id="area_m2" type="number" step="0.01" min="1" name="area_m2" value="{{ old('area_m2', $project->area_m2) }}" class="field__input">
        @error('area_m2')
            <span class="field__error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="duration_weeks" class="field__label">Срок реализации (недель)</label>
        <input id="duration_weeks" type="number" min="1" max="520" name="duration_weeks" value="{{ old('duration_weeks', $project->duration_weeks) }}" class="field__input">
        @error('duration_weeks')
            <span class="field__error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-grid form-grid--2">
    <div class="field">
        <label for="budget_min" class="field__label">Бюджет от (₸)</label>
        <input id="budget_min" type="number" min="0" name="budget_min" value="{{ old('budget_min', $project->budget_min) }}" class="field__input">
        @error('budget_min')
            <span class="field__error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="budget_max" class="field__label">Бюджет до (₸)</label>
        <input id="budget_max" type="number" min="0" name="budget_max" value="{{ old('budget_max', $project->budget_max) }}" class="field__input">
        @error('budget_max')
            <span class="field__error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="field">
    <span class="field__label">Теги (до 10)</span>
    <div class="tag-list">
        @foreach ($tags as $tag)
            <label class="tag-checkbox">
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags))>
                <span>{{ $tag->name }}</span>
            </label>
        @endforeach
    </div>
    @error('tags')
        <span class="field__error">{{ $message }}</span>
    @enderror
</div>
