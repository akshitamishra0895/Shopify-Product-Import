<tbody>  
    @php $i=0; @endphp 
    @if(count($result) > 0) 
        @foreach($result as $row) 
            @php $i++; @endphp 
            <tr id="product-row-<?= $row['id']; ?>">
                <td><?php echo $i;?></td>
                <td><?php echo $row['handle'];?></td>
                <td><?php echo $row['title'];?></td>
                <td><?php echo $row['sku'];?></td>
                <td>$<?php echo rtrim(rtrim($row['price'],'0'),'.');?></td>
                <td><?php echo $row['shopify_product_id'];?></td>
                <td><?php echo $row['status'];?></td>
            </tr>  
            @endforeach 
        @else 
            <tr>
                <td colspan="7" class="record-not-found">
                    <span>Record not found</span>
                </td>
            </tr> 
        @endif 
</tbody>