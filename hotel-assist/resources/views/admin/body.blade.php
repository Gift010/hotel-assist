<div class="page-content">
        <div class="page-header">
          <div class="container-fluid">
<div>

	<form>
		@csrf
		<div>
			
			<label>Room Title</label>
			<input type="text" name="title">
		</div>
		<div>
			
			<label>Description</label>
			<textarea name="description"> </textarea>
		</div>
		<div>
			
			<label>Price</label>
			<input type="number" name="Price">
		</div>
			<div>
			
			<label>Room Type</label>
			<select name="type">
				<option value="regular">Regular</option>
					<option value="premium">Premium</option>
						<option value="deluxr">Delux</option>
				
			</select>
		</div>
			<div>
			
			<label>Wifi</label>
				<select name="wifi">
				<option value="yes">Yes</option>
					<option value="no">No</option>
										
			</select>
		</div>
		<div>
			<label>Uploade Image</label>
			<input type="file" name="image">
		</div>
		<div>
			<input type="submit" value="Add Room">
		</div>

	</form>
</div>
</div>
</div>