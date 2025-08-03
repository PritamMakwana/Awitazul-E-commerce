<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            Nuestros Servicios
        </h4>
        <div class="row">

            <!-- 1 -->
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_1_icon">icono del servicio 1</label>
                    <input type="text" name="service_1_icon" class="form-control" placeholder="fas fa-truck"
                        value="{{ getConfig('service_1_icon') ?? old('service_1_icon') }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_1_heading">encabezado del servicio 1</label>
                    <textarea name="service_1_heading" class="form-control" placeholder="encabezado del servicio 1">{{ getConfig('service_1_heading') ?? old('service_1_heading') }}</textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>tamaño de fuente del encabezado del servicio 1</label>
                    <select name="service_1_heading_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('service_1_heading_font_size') == $size || (!getConfig('service_1_heading_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>familia de fuente del encabezado del servicio 1</label>
                    <input type="text" name="service_1_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('service_1_heading_font_family') ?? old('service_1_heading_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>color del encabezado del servicio 1</label>
                    <input type="color" name="service_1_heading_color" class="form-control"
                        value="{{ getConfig('service_1_heading_color') ?? old('service_1_heading_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_1_sub_heading">subtítulo del servicio 1</label>
                    <textarea name="service_1_sub_heading" class="form-control" placeholder="subtítulo del servicio 1">{{ getConfig('service_1_sub_heading') ?? old('service_1_sub_heading') }}</textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>tamaño de fuente del subtítulo del servicio 1</label>
                    <select name="service_1_sub_heading_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('service_1_sub_heading_font_size') == $size || (!getConfig('service_1_sub_heading_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>familia de fuente del subtítulo del servicio 1</label>
                    <input type="text" name="service_1_sub_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('service_1_sub_heading_font_family') ?? old('service_1_sub_heading_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>color del subtítulo del servicio 1</label>
                    <input type="color" name="service_1_sub_heading_color" class="form-control"
                        value="{{ getConfig('service_1_sub_heading_color') ?? old('service_1_sub_heading_color') }}">
                </div>
            </div>

            <!-- 2 -->
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_2_icon">icono del servicio 2</label>
                    <input type="text" name="service_2_icon" class="form-control" placeholder="fas fa-undo"
                        value="{{ getConfig('service_2_icon') ?? old('service_2_icon') }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_2_heading">encabezado del servicio 2</label>
                    <textarea name="service_2_heading" class="form-control" placeholder="encabezado del servicio 2">{{ getConfig('service_2_heading') ?? old('service_2_heading') }}</textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>tamaño de fuente del encabezado del servicio 2</label>
                    <select name="service_2_heading_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('service_2_heading_font_size') == $size || (!getConfig('service_2_heading_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>familia de fuente del encabezado del servicio 2</label>
                    <input type="text" name="service_2_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('service_2_heading_font_family') ?? old('service_2_heading_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>color del encabezado del servicio 2</label>
                    <input type="color" name="service_2_heading_color" class="form-control"
                        value="{{ getConfig('service_2_heading_color') ?? old('service_2_heading_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_2_sub_heading">subtítulo del servicio 2</label>
                    <textarea name="service_2_sub_heading" class="form-control" placeholder="subtítulo del servicio 2">{{ getConfig('service_2_sub_heading') ?? old('service_2_sub_heading') }}</textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>tamaño de fuente del subtítulo del servicio 2</label>
                    <select name="service_2_sub_heading_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('service_2_sub_heading_font_size') == $size || (!getConfig('service_2_sub_heading_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>familia de fuente del subtítulo del servicio 2</label>
                    <input type="text" name="service_2_sub_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('service_2_sub_heading_font_family') ?? old('service_2_sub_heading_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>color del subtítulo del servicio 2</label>
                    <input type="color" name="service_2_sub_heading_color" class="form-control"
                        value="{{ getConfig('service_2_sub_heading_color') ?? old('service_2_sub_heading_color') }}">
                </div>
            </div>

            <!-- 3 -->
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_3_icon">icono del servicio 3</label>
                    <input type="text" name="service_3_icon" class="form-control" placeholder="fas fa-piggy-bank"
                        value="{{ getConfig('service_3_icon') ?? old('service_3_icon') }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_3_heading">encabezado del servicio 3</label>
                    <textarea name="service_3_heading" class="form-control" placeholder="encabezado del servicio 3">{{ getConfig('service_3_heading') ?? old('service_3_heading') }}</textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>tamaño de fuente del encabezado del servicio 3</label>
                    <select name="service_3_heading_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('service_3_heading_font_size') == $size || (!getConfig('service_3_heading_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>familia de fuente del encabezado del servicio 3</label>
                    <input type="text" name="service_3_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('service_3_heading_font_family') ?? old('service_3_heading_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>color del encabezado del servicio 3</label>
                    <input type="color" name="service_3_heading_color" class="form-control"
                        value="{{ getConfig('service_3_heading_color') ?? old('service_3_heading_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_3_sub_heading">subtítulo del servicio 3</label>
                    <textarea name="service_3_sub_heading" class="form-control" placeholder="subtítulo del servicio 3">{{ getConfig('service_3_sub_heading') ?? old('service_3_sub_heading') }}</textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>tamaño de fuente del subtítulo del servicio 3</label>
                    <select name="service_3_sub_heading_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('service_3_sub_heading_font_size') == $size || (!getConfig('service_3_sub_heading_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>familia de fuente del subtítulo del servicio 3</label>
                    <input type="text" name="service_3_sub_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('service_3_sub_heading_font_family') ?? old('service_3_sub_heading_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>color del subtítulo del servicio 3</label>
                    <input type="color" name="service_3_sub_heading_color" class="form-control"
                        value="{{ getConfig('service_3_sub_heading_color') ?? old('service_3_sub_heading_color') }}">
                </div>
            </div>

            <!-- 4 -->
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_4_icon">icono del servicio 4</label>
                    <input type="text" name="service_4_icon" class="form-control"
                        placeholder="fas fa-hands-helping"
                        value="{{ getConfig('service_4_icon') ?? old('service_4_icon') }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_4_heading">encabezado del servicio 4</label>
                    <textarea name="service_4_heading" class="form-control" placeholder="encabezado del servicio 4">{{ getConfig('service_4_heading') ?? old('service_4_heading') }}</textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>tamaño de fuente del encabezado del servicio 4</label>
                    <select name="service_4_heading_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('service_4_heading_font_size') == $size || (!getConfig('service_4_heading_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>familia de fuente del encabezado del servicio 4</label>
                    <input type="text" name="service_4_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('service_4_heading_font_family') ?? old('service_4_heading_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>color del encabezado del servicio 4</label>
                    <input type="color" name="service_4_heading_color" class="form-control"
                        value="{{ getConfig('service_4_heading_color') ?? old('service_4_heading_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="service_4_sub_heading">subtítulo del servicio 4</label>
                    <textarea name="service_4_sub_heading" class="form-control" placeholder="subtítulo del servicio 4">{{ getConfig('service_4_sub_heading') ?? old('service_4_sub_heading') }}</textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>tamaño de fuente del subtítulo del servicio 4</label>
                    <select name="service_4_sub_heading_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('service_4_sub_heading_font_size') == $size || (!getConfig('service_4_sub_heading_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>familia de fuente del subtítulo del servicio 4</label>
                    <input type="text" name="service_4_sub_heading_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('service_4_sub_heading_font_family') ?? old('service_4_sub_heading_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>color del subtítulo del servicio 4</label>
                    <input type="color" name="service_4_sub_heading_color" class="form-control"
                        value="{{ getConfig('service_4_sub_heading_color') ?? old('service_4_sub_heading_color') }}">
                </div>
            </div>


        </div>
    </div>
</div>
