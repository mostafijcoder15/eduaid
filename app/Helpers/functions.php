<?php 

function nf($value, $decimal=2){
    if(empty($value)) $value=0.00;
    return number_format($value, $decimal);
} 
 

function cn($object, $string, $if_false="Unavailable"){

    $properties=explode('.', $string);

    foreach($properties as $property){
        
        if(empty($object->$property)) return $if_false;
        else{
            $object=$object->$property;
        }

    }

    if(empty($object)) return $if_false;
    return $object;

}
 
 
function model($name){
    return "\\App\\Models\\{$name}";
}

function ddf($date, $format=NULL, $default=NULL){

    if(empty($format)) $format='d M Y';

    if(empty($date)) return $default;
    return date($format, strtotime($date));

}

function months($month_format='M'){

    $months=[];

    for($i=1; $i<=12; $i++){
        $months[$i] = date($month_format, mktime(0, 0, 0, $i, 1));
    }

    return $months;

}

function no_img($path="website/assets/images/no_img.jpg"){
    return asset($path);
}
 

function number_check($number=1){
    if ($number % 2 == 0){
        return "even";
      } elseif ($number % 2 == 1) {
        return "odd";
      }
}



function upload_aws_media(
    \Illuminate\Http\UploadedFile $file,
    $args=[],
    string $folder_path=NULL
){

    if(empty($folder_path)) $folder_path='aws_media';
    else $folder_path=trim($folder_path, '/');

    $attr=[
        'model'=>NULL,
        'model_id'=>NULL,
        'folder_path'=>$folder_path
    ];

    if($args) $attr=array_merge($attr, $args);

    $aws_media=\App\Models\AwsMedia::create($attr);
    $aws_media->original_name=$file->getClientOriginalName();
    $aws_media->extension=$file->getClientOriginalExtension();
    $aws_media->type=$file->getMimeType();
    $aws_media->size=$file->getSize();

    do{
        $filename=uniqid($aws_media->id).'.'.$aws_media->extension;
    }while(\Storage::disk('s3')->exists($folder_path.'/'.$filename));

    $aws_media->file=$filename;
    $aws_media->save();

    $file->storeAs($folder_path, $filename, 's3');

    //\Storage::disk('media')->put($media->file, $file->getRealPath());

    return $aws_media;

}

function delete_aws_media($id_or_file){

    $aws_media=NULL;

    if(is_int($id_or_file)){

        $aws_media=\App\Models\AwsMedia::find($id_or_file);

    }elseif(is_string($id_or_file)){

        $aws_media=\App\Models\AwsMedia::Where('file', $id_or_file)->first();

    }

    if(empty($aws_media)) return FALSE;

    if(empty($aws_media->folder_path)) $folder_path='aws_media';
    else $folder_path=$aws_media->folder_path;

    if(\Storage::disk('s3')->exists($folder_path.'/'.$aws_media->file)){

        \Storage::disk('s3')->delete($folder_path.'/'.$aws_media->file);

    }

    if($aws_media->delete()) return TRUE;
    return FALSE;

}

function aws_media_url($id_or_file){

    $aws_media=NULL;

    if(is_int($id_or_file)){

        $aws_media=\App\Models\AwsMedia::find($id_or_file);

    }elseif(is_string($id_or_file)){

        $aws_media=\App\Models\AwsMedia::Where('file', $id_or_file)->first();

    }

    if(empty($aws_media)) return FALSE;

    if(empty($aws_media->folder_path)) $folder_path='aws_media';
    else $folder_path=$aws_media->folder_path;

    return \Storage::disk('s3')->url($folder_path.'/'.$aws_media->file);

}


if(!function_exists('named_aws_media')){

    function named_aws_media(\App\Models\AwsMedia $aws_media, $suffix=NULL){

        $new_filename='download_'.uniqid();
        $lead=$aws_media->lead;

        if($lead){
            $new_filename=str_slug("{$lead->given_name}_{$lead->family_name}_{$aws_media->document_type}", "_");
        }

        if($suffix){

            $new_filename.='_'.str_slug($suffix, '_').'.'.$aws_media->extension;

        }else $new_filename.='.'.$aws_media->extension;

        return $new_filename;

    }

}


function download_aws_media($aws_media_id, string $suffix=NULL){

    $aws_media=\App\Models\AwsMedia::find($aws_media_id);

    if(empty($aws_media)) return abort(404);

    $file_exists=\Storage::disk('s3')->exists($aws_media->folder_path.'/'.$aws_media->file);

    if(!$file_exists) return abort(404);

    /*$new_filename='download_'.uniqid();
    $lead=$aws_media->lead;

    if($lead){

        $new_filename=str_slug("{$lead->given_name}_{$lead->family_name}_{$aws_media->document_type}", "_");

    }

    if($suffix){

        $new_filename.='_'.str_slug($suffix, '_').'.'.$aws_media->extension;

    }else $new_filename.='.'.$aws_media->extension;*/

    $new_filename=named_aws_media($aws_media, $suffix);

    $headers=[];

    return \Storage::disk('s3')->download(
        $aws_media->folder_path.'/'.$aws_media->file,
        $new_filename,
        $headers
    );

}

function update_aws_media(
    $aws_media_id,
    \Illuminate\Http\UploadedFile $new_file
){

    $aws_media=\App\Models\AwsMedia::find($aws_media_id);

    if(empty($aws_media)) return FALSE;

    if(empty($aws_media->folder_path)) $folder_path='aws_media';
    else $folder_path=$aws_media->folder_path;

    $old_file=$folder_path.'/'.$aws_media->file;

    $aws_media->original_name=$new_file->getClientOriginalName();
    $aws_media->extension=$new_file->getClientOriginalExtension();
    $aws_media->type=$new_file->getMimeType();
    $aws_media->size=$new_file->getSize();

    do{
        $filename=uniqid($aws_media->id).'.'.$aws_media->extension;
    }while(\Storage::disk('s3')->exists($folder_path.'/'.$filename));

    $aws_media->file=$filename;
    $aws_media->save();

    $new_file->storeAs($folder_path, $filename, 's3');

    if(\Storage::disk('s3')->exists($old_file)){

        \Storage::disk('s3')->delete($old_file);

    }

    return $aws_media;

}


if(!function_exists('tmp_aws_media')){

   function tmp_aws_media($aws_media){

        if(is_int($aws_media)){
            $aws_media=\App\Models\AwsMedia::find($aws_media);
        }

        if(!$aws_media instanceof \App\Models\AwsMedia){
            return NULL;
        }

        $file_exists = \Storage::disk('tmp_aws_media')->exists($aws_media->file);

        if(empty($file_exists)){ 
            $content = \Storage::disk('s3')->get($aws_media->folder_path.'/'.$aws_media->file);  
            \Storage::disk('tmp_aws_media')->put($aws_media->file, $content); 
        } 

        $url = \Storage::disk('tmp_aws_media')->url(
            $aws_media->file
        );
 
        return $url; 

   }

}
