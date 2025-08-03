<div class="card main-card mb-3">
    <div class="card-body">
        <h4 class="card-title">
            portafolio
        </h4>
        <div class="row">


            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="portfolio_title">título del portafolio</label>
                    <textarea name="portfolio_title" class="form-control" placeholder="título del portafolio">{{ getConfig('portfolio_title') ?? old('portfolio_title') }}</textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>tamaño de fuente del título del portafolio</label>
                    <select name="portfolio_title_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('portfolio_title_font_size') == $size || (!getConfig('portfolio_title_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>familia de fuente del título del portafolio</label>
                    <input type="text" name="portfolio_title_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('portfolio_title_font_family') ?? old('portfolio_title_font_family') }}">
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>color del título del portafolio</label>
                    <input type="color" name="portfolio_title_color" class="form-control"
                        value="{{ getConfig('portfolio_title_color') ?? old('portfolio_title_color') }}">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group mt-3">
                    <label for="portfolio_desc">descripción del portafolio</label>
                    <textarea name="portfolio_desc" class="form-control" placeholder="descripción del portafolio">{{ getConfig('portfolio_desc') ?? old('portfolio_desc') }}</textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>tamaño de fuente de la descripción del portafolio</label>
                    <select name="portfolio_desc_font_size" class="form-control">
                        @foreach (['default', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $size)
                            <option value="{{ $size }}"
                                {{ getConfig('portfolio_desc_font_size') == $size || (!getConfig('portfolio_desc_font_size') && $size == 'default') ? 'selected' : '' }}>
                                {{ $size }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>familia de fuente de la descripción del portafolio</label>
                    <input type="text" name="portfolio_desc_font_family" class="form-control"
                        placeholder="Ejemplo: Arial"
                        value="{{ getConfig('portfolio_desc_font_family') ?? old('portfolio_desc_font_family') }}">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mt-3">
                    <label>color de la descripción del portafolio</label>
                    <input type="color" name="portfolio_desc_color" class="form-control"
                        value="{{ getConfig('portfolio_desc_color') ?? old('portfolio_desc_color') }}">
                </div>
            </div>


        </div>
    </div>
</div>
