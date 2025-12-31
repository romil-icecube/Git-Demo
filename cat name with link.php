 <div class="cat_name">
     <?php the_category(', '); ?>    
 </div>

 


<!-- ========================================= 2nd way ====================================== -->


<?php $categories = get_categories();


or


<?php $categories = get_the_category();


$category_names = [];
foreach ($categories as $category){
    $category_names[] = $category->cat_name;
} ?>
<h2 class="name">
    <?php echo implode(', ', $category_names); ?>
</h2>



<!-- ========================================= 3rd way ====================================== -->



<?php foreach(get_the_category() as $category): ?>  
    <?php $catname = $category->cat_name; 
        $category_id = get_cat_ID($catname);
        $category_link = get_category_link( $category_id );
    ?>
    <a href="<?php echo $category_link; ?>"><?php echo $catname . ','; ?></a>
<?php endforeach; ?>
            



<!-- term name of custom taxonomies -->



<?php 
    $terms = get_the_terms( $post->ID, 'block_type' ); 
    foreach($terms as $term) {
      echo $term->name;
    }
?>