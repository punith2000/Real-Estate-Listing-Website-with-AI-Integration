<div class="col-12">
  <button type="button" id="generateAiBtn" class="btn btn-warning">Generate AI Description</button>
</div>

<div class="col-12">
  <label class="form-label">Description</label>
  <textarea name="description" id="description" rows="5" class="form-control">{{ old('description', $property->description ?? '') }}</textarea>
</div>